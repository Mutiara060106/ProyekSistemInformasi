<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /**
     * Maksimal percobaan gagal & jendela blokir (15 menit) sesuai OWASP ASVS Level 1.
     */
    private const MAX_LOGIN_ATTEMPTS = 5;
    private const DECAY_SECONDS = 900; // 15 menit

    // Menampilkan halaman login
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('Login');
    }

    // Memproses login Owner
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:191',
            'password' => 'required|string|max:255',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $identifier = trim((string) $request->input('username'));
        $throttleKey = 'login:' . Str::lower($identifier) . '|' . ($request->ip() ?: 'unknown');

        // 1. Proteksi Brute Force (Rate Limiting)
        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_LOGIN_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $minutes = (int) ceil($seconds / 60);

            return back()
                ->withInput($request->only('username'))
                ->with('error', "Terlalu banyak percobaan masuk yang gagal. Silakan coba lagi dalam {$minutes} menit.");
        }

        // 2. Cari pengguna berdasarkan username atau email (case-insensitive untuk email)
        $user = Pengguna::where('username', $identifier)
            ->orWhereRaw('LOWER(email) = ?', [Str::lower($identifier)])
            ->first();

        // 3. Verifikasi hash kata sandi secara konstan; hindari plaintext fallback & user enumeration
        $genericError = 'Username/email atau kata sandi salah! Periksa kembali akun Anda.';

        if (!$user || !Hash::check((string) $request->input('password'), (string) $user->password_hash)) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            return back()
                ->withInput($request->only('username'))
                ->with('error', $genericError)
                ->withErrors(['username' => $genericError]);
        }

        // 4. Pastikan akun aktif
        if ((int) ($user->status_aktif ?? 0) !== 1) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            return back()
                ->withInput($request->only('username'))
                ->with('error', $genericError);
        }

        // 5. Rehash otomatis jika algoritma/cost perlu ditingkatkan
        if (Hash::needsRehash($user->password_hash)) {
            $user->password_hash = Hash::make((string) $request->input('password'));
            $user->save();
        }

        // Bersihkan rate limiter setelah berhasil masuk
        RateLimiter::clear($throttleKey);

        // 6. Login berhasil & regenerasi Session ID (mencegah Session Fixation)
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $now = now()->timestamp;
        $request->session()->put([
            'auth_login_at' => $now,
            'auth_last_activity' => $now,
            'auth_session_version' => (int) ($user->session_version ?? 1),
        ]);

        return redirect()->intended(route('dashboard'));
    }

    // Logout Owner (hancurkan session di sisi server)
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah keluar dengan aman.');
    }
}
