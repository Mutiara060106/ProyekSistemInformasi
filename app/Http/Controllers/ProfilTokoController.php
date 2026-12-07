<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfilTokoController extends Controller
{
    /**
     * Path file JSON penyimpanan data profil toko
     */
    public static function getStoragePath(): string
    {
        return storage_path('app/store_profile.json');
    }

    /**
     * Data profil toko default
     */
    public static function defaultProfile(): array
    {
        return [
            'nama' => 'Toko Listrik Sinar Sejahtera',
            'deskripsi' => 'Toko Listrik Sinar Sejahtera menjual perlengkapan listrik untuk rumah dan usaha, dari kabel, lampu, saklar, sampai MCB.',
            'alamat' => 'Jl. Bau Massepe No.75, Sumpang Minangae, Parepare',
            'alamat_lengkap' => 'Jl. Bau Massepe No.75, Sumpang Minangae, Kec. Bacukiki Barat, Kota Parepare, Sulawesi Selatan 91121',
            'wa' => '0851-4136-6673',
            'wa_clean' => '6285141366673',
            'ig' => '@toko_listrik_sinar_sejahtera',
            'buka' => '08.00',
            'tutup' => '22.00',
            'logo' => null,
        ];
    }

    /**
     * Mengambil data profil toko (dari file JSON atau fallback)
     */
    public static function getProfile(): array
    {
        $path = self::getStoragePath();
        if (File::exists($path)) {
            $json = File::get($path);
            $data = json_decode($json, true);
            if (is_array($data)) {
                return array_merge(self::defaultProfile(), $data);
            }
        }

        // Simpan default pertama kali jika belum ada file
        $default = self::defaultProfile();
        try {
            $dir = dirname($path);
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            File::put($path, json_encode($default, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        } catch (\Throwable $e) {}

        return $default;
    }

    /**
     * Tampilkan halaman Profil & Informasi Toko
     */
    public function index()
    {
        $profile = self::getProfile();
        $ownerEmail = Auth::user()?->email ?? '';
        return view('profil-toko', compact('profile', 'ownerEmail'));
    }

    /**
     * Simpan pembaruan profil toko & sinkronkan ke publik
     */
    public function update(Request $request)
    {
        $authUser = Auth::user();
        $userId = $authUser?->id_pengguna;

        $request->validate([
            'nama' => 'required|string|max:120',
            'deskripsi' => 'nullable|string|max:1000',
            'alamat' => 'required|string|max:255',
            'wa' => 'required|string|max:30',
            'ig' => 'nullable|string|max:60',
            'buka' => 'nullable|string|max:15',
            'tutup' => 'nullable|string|max:15',
            'owner_email' => [
                'nullable',
                'email:rfc',
                'max:191',
                $userId
                    ? Rule::unique('tbl_pengguna', 'email')->ignore($userId, 'id_pengguna')
                    : Rule::unique('tbl_pengguna', 'email'),
            ],
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama.required' => 'Nama toko wajib diisi.',
            'alamat.required' => 'Alamat toko wajib diisi.',
            'wa.required' => 'Nomor WhatsApp wajib diisi.',
            'owner_email.email' => 'Format email akun Owner tidak valid.',
            'owner_email.unique' => 'Email tersebut sudah digunakan oleh akun lain.',
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus JPG, JPEG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        if ($authUser && $request->filled('owner_email')) {
            $newEmail = Str::lower(trim((string) $request->input('owner_email')));
            if ($newEmail !== Str::lower((string) ($authUser->email ?? ''))) {
                $authUser->email = $newEmail;
                $authUser->save();
            }
        }

        $current = self::getProfile();

        $nama = trim(strip_tags((string) $request->input('nama', $current['nama'])));
        $deskripsi = trim(strip_tags((string) $request->input('deskripsi', $current['deskripsi'])));
        $alamat = trim(strip_tags((string) $request->input('alamat', $current['alamat'])));
        $wa = trim(strip_tags((string) $request->input('wa', $current['wa'])));
        $ig = trim(strip_tags((string) $request->input('ig', $current['ig'])));
        $buka = trim(strip_tags((string) $request->input('buka', $current['buka'])));
        $tutup = trim(strip_tags((string) $request->input('tutup', $current['tutup'])));

        // Normalisasi nomor WhatsApp untuk wa.me
        $waClean = preg_replace('/[^0-9]/', '', $wa);
        if (str_starts_with($waClean, '0')) {
            $waClean = '62' . substr($waClean, 1);
        } elseif (!str_starts_with($waClean, '62') && !empty($waClean)) {
            $waClean = '62' . $waClean;
        }

        // Format Instagram handle
        $igClean = $ig;
        if (!empty($igClean) && !str_starts_with($igClean, '@')) {
            $igClean = '@' . $igClean;
        }

        $logoPath = $current['logo'];

        // Handle upload logo baru dengan ekstensi dari MIME terdeteksi
        if ($request->hasFile('logo') && $request->file('logo')->isValid()) {
            $file = $request->file('logo');
            $ext = $file->extension() ?: 'png';
            $filename = 'custom-logo-toko.' . $ext;
            $destination = public_path('images');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $logoPath = 'images/' . $filename . '?v=' . time();
        }

        // Handle reset ke logo standar
        if ($request->input('reset_logo') === '1') {
            $logoPath = null;
        }

        $updated = [
            'nama' => $nama ?: 'Toko Listrik Sinar Sejahtera',
            'deskripsi' => $deskripsi,
            'alamat' => $alamat,
            'alamat_lengkap' => $alamat,
            'wa' => $wa,
            'wa_clean' => $waClean ?: '6285141366673',
            'ig' => $igClean,
            'buka' => $buka ?: '08.00',
            'tutup' => $tutup ?: '22.00',
            'logo' => $logoPath,
        ];

        $path = self::getStoragePath();
        File::put($path, json_encode($updated, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Sinkronkan juga ke session untuk backward compatibility
        session(['store_profile' => $updated]);

        return redirect()->route('profil-toko')->with('success', 'Profil toko berhasil disimpan. Halaman publik sudah diperbarui.');
    }
}
