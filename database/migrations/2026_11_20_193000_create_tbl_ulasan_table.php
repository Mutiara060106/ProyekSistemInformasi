<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * C.2.7 Tabel ulasan (rating dan ulasan e-WOM)
     */
    public function up(): void
    {
        if (!Schema::hasTable('tbl_ulasan')) {
            Schema::create('tbl_ulasan', function (Blueprint $table) {
                // No 1: id_ulasan (INT UNSIGNED, auto increment, PK) - FR-069
                $table->increments('id_ulasan');

                // No 2: nama_pengulas (VARCHAR(50), Wajib, 2-50 karakter) - FR-067, FR-072
                $table->string('nama_pengulas', 50);

                // No 3: no_hp (VARCHAR(15), Wajib, 9-15 digit, hanya terlihat owner) - FR-067, FR-075
                $table->string('no_hp', 15);

                // No 4: alamat (VARCHAR(200), Wajib, maks 200 karakter) - FR-067, FR-075
                $table->string('alamat', 200);

                // No 5: rating (TINYINT UNSIGNED, Wajib, CHECK rating BETWEEN 1 AND 5) - FR-067
                $table->unsignedTinyInteger('rating');

                // No 6: isi_ulasan (VARCHAR(500), Wajib, 10-500 karakter) - FR-067, FR-082
                $table->string('isi_ulasan', 500);

                // No 7: status (ENUM('Pending','Approved','Rejected'), Default 'Pending') - FR-069, FR-071, FR-073
                $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');

                // No 8: tanggal_kirim (DATETIME, Wajib, terisi otomatis saat ulasan dikirim) - FR-069
                $table->dateTime('tanggal_kirim')->useCurrent();

                // No 9: tanggal_moderasi (DATETIME, Tidak wajib, terisi saat owner moderasi) - FR-077, FR-078
                $table->dateTime('tanggal_moderasi')->nullable();

                // No 10: alamat_ip (VARCHAR(45), Wajib, untuk pembatasan 3 ulasan per jam) - FR-070
                $table->string('alamat_ip', 45);
            });

            // Tambahkan CHECK constraint rating BETWEEN 1 AND 5
            try {
                DB::statement('ALTER TABLE tbl_ulasan ADD CONSTRAINT chk_rating_range CHECK (rating BETWEEN 1 AND 5)');
            } catch (\Throwable $e) {
                // Abaikan jika database engine tidak mendukung CHECK
            }

            // Buat VIEW ulasan agar query SELECT * FROM ulasan juga kompatibel
            try {
                DB::statement('CREATE OR REPLACE VIEW ulasan AS SELECT * FROM tbl_ulasan');
            } catch (\Throwable $e) {
                // Abaikan jika tidak diizinkan
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        try {
            DB::statement('DROP VIEW IF EXISTS ulasan');
        } catch (\Throwable $e) {}

        Schema::dropIfExists('tbl_ulasan');
    }
};
