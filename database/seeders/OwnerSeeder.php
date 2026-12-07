<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OwnerSeeder extends Seeder
{
    /**
     * Membuat atau memperbarui akun default Owner dengan email terdaftar.
     * Kredensial dapat dikustomisasi melalui .env (OWNER_USERNAME, OWNER_EMAIL, OWNER_PASSWORD).
     */
    public function run(): void
    {
        $name = (string) env('OWNER_NAME', 'Hubaib Shiddiq');
        $username = trim((string) env('OWNER_USERNAME', 'owner'));
        $email = Str::lower(trim((string) env('OWNER_EMAIL', 'owner@example.com')));
        $password = (string) env('OWNER_PASSWORD', 'SinarOwner123!');

        $existingByUsername = Pengguna::where('username', $username)->first();
        $existingByEmail = Pengguna::whereRaw('LOWER(email) = ?', [$email])->first();

        $target = $existingByUsername ?? $existingByEmail;

        if ($target) {
            $target->nama_pengguna = $name;
            $target->username = $username;
            $target->email = $email;
            $target->role = 'Owner';
            $target->password_hash = Hash::make($password);
            $target->status_aktif = 1;
            $target->save();
        } else {
            Pengguna::create([
                'nama_pengguna' => $name,
                'username' => $username,
                'email' => $email,
                'role' => 'Owner',
                'password_hash' => Hash::make($password),
                'status_aktif' => 1,
                'session_version' => 1,
            ]);
        }
    }
}
