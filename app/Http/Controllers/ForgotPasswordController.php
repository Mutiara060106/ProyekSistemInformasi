<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordMail;
use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    /**
     * Masa berlaku token reset sandi (20 menit, dalam rentang 15-30 menit ASVS L1).
     */
    private const TOKEN_EXPIRE_MINUTES = 20;

    /**
     * Batas rate limit request lupa sandi (maks 3 permintaan dalam 15 menit per IP / email).
     */
    private const MAX_FORGOT_ATTEMPTS = 3;
    private const FORGOT_DECAY_SECONDS = 900;

    /**
     * Tampilkan form permintaan lupa sandi.
     */
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Proses permintaan reset sandi dan kirim email jika terdaftar (anti-enumeration).
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email:rfc|max:191',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = Str::lower(trim((string) $request->input('email')));
        $ip = $request->ip() ?: 'unknown';

        // Rate limit per IP dan per pasangan IP+Email agar tidak disalahgunakan untuk spam email
        $ipKey = 'forgot-ip:' . $ip;
        $emailKey = 'forgot-email:' . sha1($email . '|' . $ip);

        if (RateLimiter::tooManyAttempts($ipKey, self::MAX_FORGOT_ATTEMPTS) ||
            RateLimiter::tooManyAttempts($emailKey, self::MAX_FORGOT_ATTEMPTS)) {
            $seconds = max(RateLimiter::availableIn($ipKey), RateLimiter::availableIn($emailKey));
            $minutes = max(1, (int) ceil($seconds / 60));

            return back()
                ->withInput($request->only('email'))
                ->with('error', "Terlalu banyak permintaan reset kata sandi. Silakan coba kembali dalam {$minutes} menit.");
        }

        RateLimiter::hit($ipKey, self::FORGOT_DECAY_SECONDS);
        RateLimiter::hit($emailKey, self::FORGOT_DECAY_SECONDS);

        $genericSuccess = 'Jika email terdaftar, tautan reset kata sandi telah dikirim ke email Anda. Silakan periksa kotak masuk atau folder spam.';

        $user = Pengguna::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user && (int) ($user->status_aktif ?? 0) === 1) {
            try {
                // Token acak kriptografis minimal 32 byte (64 karakter hex)
                $plainToken = bin2hex(random_bytes(32));
                $hashedToken = hash('sha256', $plainToken);
                $now = Carbon::now();
                $expiresAt = $now->copy()->addMinutes(self::TOKEN_EXPIRE_MINUTES);

                // Simpan hanya versi hash ke database (hapus token lama jika ada -> single-use)
                DB::table('password_reset_tokens')->where('email', $user->email)->delete();
                DB::table('password_reset_tokens')->insert([
                    'email' => $user->email,
                    'token' => $hashedToken,
                    'expires_at' => $expiresAt,
                    'created_at' => $now,
                ]);

                $resetUrl = route('password.reset', [
                    'token' => $plainToken,
                    'email' => $user->email,
                ]);

                Mail::to($user->email)->send(new ResetPasswordMail(
                    $user->nama_pengguna ?? 'Owner',
                    $resetUrl,
                    self::TOKEN_EXPIRE_MINUTES
                ));
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim email reset password', [
                    'error' => $e->getMessage(),
                ]);
                // Tetap kembalikan pesan generik agar tidak membocorkan informasi akun/infrastruktur
            }
        }

        return back()->with('status', $genericSuccess);
    }

    /**
     * Tampilkan form buat kata sandi baru jika token valid & belum kadaluarsa.
     */
    public function showResetForm(Request $request)
    {
        $token = trim((string) $request->query('token', ''));
        $email = trim((string) $request->query('email', ''));

        $validation = $this->validateTokenRecord($email, $token);

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
            'tokenValid' => $validation['valid'],
            'tokenError' => $validation['error'],
        ]);
    }

    /**
     * Proses pembaruan kata sandi baru, hapus token, dan invalidasi seluruh sesi lama.
     */
    public function resetPassword(Request $request)
    {
        $ipKey = 'reset-ip:' . ($request->ip() ?: 'unknown');
        if (RateLimiter::tooManyAttempts($ipKey, 10)) {
            return back()->with('error', 'Terlalu banyak percobaan reset sandi. Silakan tunggu beberapa menit.');
        }
        RateLimiter::hit($ipKey, 900);

        $request->validate([
            'token' => 'required|string|size:64',
            'email' => 'required|email:rfc|max:191',
            'password' => [
                'required',
                'string',
                'min:8',
                'max:128',
                'confirmed',
                'regex:/[a-zA-Z]/',
                'regex:/[0-9\W_]/',
            ],
        ], [
            'token.required' => 'Token reset tidak valid.',
            'token.size' => 'Format token reset tidak valid.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.regex' => 'Kata sandi baru harus mengandung kombinasi huruf dan angka/simbol.',
        ]);

        $email = Str::lower(trim((string) $request->input('email')));
        $plainToken = trim((string) $request->input('token'));

        $validation = $this->validateTokenRecord($email, $plainToken);
        if (!$validation['valid']) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', $validation['error']);
        }

        $user = Pengguna::whereRaw('LOWER(email) = ?', [$email])->first();
        if (!$user || (int) ($user->status_aktif ?? 0) !== 1) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Tautan reset kata sandi tidak valid atau akun tidak aktif.');
        }

        // Jalankan pembaruan password, penghapusan token (single-use), & invalidasi seluruh sesi lama
        DB::transaction(function () use ($user, $request) {
            $user->password_hash = Hash::make((string) $request->input('password'));
            $user->remember_token = null;
            $user->session_version = ((int) ($user->session_version ?? 1)) + 1;
            $user->save();

            // Hapus token agar single-use
            DB::table('password_reset_tokens')->whereRaw('LOWER(email) = ?', [Str::lower($user->email)])->delete();

            // Hapus sesi di tabel sessions jika tersedia
            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->where('user_id', $user->id_pengguna)->delete();
            }
        });

        RateLimiter::clear($ipKey);

        return redirect()
            ->route('login')
            ->with('status', 'Kata sandi berhasil diperbarui! Semua sesi lama telah diakhiri. Silakan masuk dengan kata sandi baru Anda.');
    }

    /**
     * Memvalidasi token reset terhadap hash di database dan waktu kadaluarsa.
     */
    private function validateTokenRecord(string $email, string $plainToken): array
    {
        if ($email === '' || $plainToken === '' || strlen($plainToken) !== 64 || !ctype_xdigit($plainToken)) {
            return [
                'valid' => false,
                'error' => 'Tautan reset kata sandi tidak valid. Silakan ajukan permintaan tautan reset baru.',
            ];
        }

        $record = DB::table('password_reset_tokens')
            ->whereRaw('LOWER(email) = ?', [Str::lower($email)])
            ->first();

        if (!$record) {
            return [
                'valid' => false,
                'error' => 'Tautan reset kata sandi tidak ditemukan atau sudah pernah digunakan. Silakan minta tautan baru.',
            ];
        }

        $expiresAt = $record->expires_at
            ? Carbon::parse($record->expires_at)
            : Carbon::parse($record->created_at)->addMinutes(self::TOKEN_EXPIRE_MINUTES);

        if ($expiresAt->isPast()) {
            DB::table('password_reset_tokens')->where('email', $record->email)->delete();

            return [
                'valid' => false,
                'error' => 'Tautan reset kata sandi telah kadaluarsa (berlaku ' . self::TOKEN_EXPIRE_MINUTES . ' menit). Silakan minta tautan baru.',
            ];
        }

        $expectedHash = (string) $record->token;
        $providedHash = hash('sha256', $plainToken);

        if (!hash_equals($expectedHash, $providedHash)) {
            return [
                'valid' => false,
                'error' => 'Token reset kata sandi tidak cocok atau tidak valid. Silakan minta tautan baru.',
            ];
        }

        return [
            'valid' => true,
            'error' => null,
        ];
    }
}
