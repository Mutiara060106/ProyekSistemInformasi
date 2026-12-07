<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OwnerProfileController extends Controller
{
    private const META_FILE = 'owner_profile.json';

    /**
     * Ambil data profil owner saat ini untuk ditampilkan di header & modal Edit Profil.
     */
    public static function getOwnerProfileData(?Pengguna $user = null): array
    {
        $user = $user ?? Auth::user();
        $meta = self::readMeta();

        $nama = trim((string) ($user->nama_pengguna ?? 'Hubaib Shiddiq'));
        if ($nama === '') {
            $nama = 'Hubaib Shiddiq';
        }

        $email = trim((string) ($user->email ?? ''));

        $noHp = trim((string) ($meta['no_hp'] ?? '0851-4136-6673'));
        $fotoPath = !empty($meta['foto_profil']) ? (string) $meta['foto_profil'] : null;
        $fotoUrl = ($fotoPath && Storage::disk('public')->exists($fotoPath))
            ? asset('storage/' . $fotoPath)
            : null;

        return [
            'nama' => $nama,
            'initials' => self::makeInitials($nama),
            'email' => $email,
            'no_hp' => $noHp,
            'role_label' => 'Owner',
            'role_badge' => 'OWNER',
            'foto_url' => $fotoUrl,
        ];
    }

    /**
     * Kembalikan data profil owner dalam format JSON.
     */
    public function show()
    {
        return response()->json([
            'success' => true,
            'profile' => self::getOwnerProfileData(),
        ]);
    }

    /**
     * Simpan perubahan profil & kata sandi owner.
     */
    public function update(Request $request)
    {
        /** @var Pengguna|null $user */
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login tidak ditemukan. Silakan masuk kembali.',
            ], 401);
        }

        $validated = $request->validate([
            'nama_pengguna' => 'required|string|max:100',
            'email' => 'nullable|email:rfc|max:191',
            'no_hp' => 'nullable|string|max:30',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'hapus_foto' => 'nullable|in:0,1',
            'current_password' => 'nullable|string|max:255',
            'new_password' => 'nullable|string|max:255',
            'new_password_confirmation' => 'nullable|string|max:255',
        ], [
            'nama_pengguna.required' => 'Nama lengkap wajib diisi.',
            'nama_pengguna.max' => 'Nama lengkap maksimal 100 karakter.',
            'email.email' => 'Format alamat email tidak valid.',
            'foto_profil.image' => 'File foto profil harus berupa gambar.',
            'foto_profil.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto_profil.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        // Validasi perubahan kata sandi (jika salah satu field kata sandi diisi)
        $currentPassword = (string) $request->input('current_password', '');
        $newPassword = (string) $request->input('new_password', '');
        $confirmPassword = (string) $request->input('new_password_confirmation', '');
        $wantsPasswordChange = ($currentPassword !== '' || $newPassword !== '' || $confirmPassword !== '');

        if ($wantsPasswordChange) {
            $errors = [];

            if ($currentPassword === '') {
                $errors['current_password'] = ['Kata sandi saat ini wajib diisi untuk mengubah kata sandi.'];
            } elseif (!Hash::check($currentPassword, (string) $user->password_hash)) {
                $errors['current_password'] = ['Kata sandi saat ini tidak sesuai.'];
            }

            if (mb_strlen($newPassword) < 8) {
                $errors['new_password'] = ['Kata sandi baru minimal 8 karakter.'];
            }

            if ($newPassword !== $confirmPassword) {
                $errors['new_password_confirmation'] = ['Konfirmasi kata sandi baru tidak cocok.'];
            }

            if (!empty($errors)) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Periksa kembali data kata sandi Anda.',
                        'errors' => $errors,
                    ], 422);
                }
                return back()->withErrors($errors)->withInput();
            }
        }

        // Update tabel tbl_pengguna
        $user->nama_pengguna = trim((string) $validated['nama_pengguna']);
        if (!empty($validated['email'])) {
            $user->email = Str::lower(trim((string) $validated['email']));
        }

        if ($wantsPasswordChange) {
            $user->password_hash = Hash::make($newPassword);
            $user->session_version = ((int) ($user->session_version ?? 1)) + 1;
        }

        $user->save();

        // Sinkronkan session_version pada sesi aktif agar tidak ter-logout sendiri
        if ($wantsPasswordChange) {
            $request->session()->put('auth_session_version', (int) $user->session_version);
        }

        // Update metadata tambahan (no_hp & foto_profil)
        $meta = self::readMeta();
        $meta['no_hp'] = trim((string) ($validated['no_hp'] ?? ''));

        if ($request->hasFile('foto_profil')) {
            $oldPath = $meta['foto_profil'] ?? null;
            $storedPath = $request->file('foto_profil')->store('owner-profile', 'public');
            $meta['foto_profil'] = $storedPath;

            if ($oldPath && $oldPath !== $storedPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        } elseif ($request->input('hapus_foto') === '1') {
            $oldPath = $meta['foto_profil'] ?? null;
            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
            $meta['foto_profil'] = null;
        }

        Storage::disk('public')->put(
            self::META_FILE,
            json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        $profile = self::getOwnerProfileData($user);
        $message = $wantsPasswordChange
            ? 'Profil dan kata sandi owner berhasil diperbarui.'
            : 'Data profil owner berhasil diperbarui.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'profile' => $profile,
            ]);
        }

        return back()->with('success', $message);
    }

    private static function readMeta(): array
    {
        if (!Storage::disk('public')->exists(self::META_FILE)) {
            return [];
        }

        $decoded = json_decode((string) Storage::disk('public')->get(self::META_FILE), true);
        return is_array($decoded) ? $decoded : [];
    }

    private static function makeInitials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            if ($part !== '') {
                $initials .= mb_strtoupper(mb_substr($part, 0, 1));
            }
        }
        return $initials !== '' ? $initials : 'HS';
    }
}
