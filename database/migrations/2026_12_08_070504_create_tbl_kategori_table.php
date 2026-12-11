
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tbl_kategori')) {
            Schema::create('tbl_kategori', function (Blueprint $table) {
                $table->id('id_kategori');
                $table->string('nama_kategori');
                $table->text('deskripsi')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Sengaja tidak menghapus tabel untuk melindungi
        // tabel kategori yang sudah ada di database utama.
    }
};
