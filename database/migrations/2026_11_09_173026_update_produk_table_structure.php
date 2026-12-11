
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            // Hapus index unik sebelum menghapus kolom
            $table->dropUnique(['kode_produk']);

            $table->dropColumn([
                'kode_produk',
                'kategori',
                'deskripsi'
            ]);

            $table->renameColumn('id', 'id_produk');
        });

        Schema::table('produk', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kategori')->nullable();
            $table->integer('stok_minimum')->default(5);
            $table->string('status_stok')->default('Aman');
        });
    }

    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->dropColumn([
                'id_kategori',
                'stok_minimum',
                'status_stok'
            ]);

            $table->renameColumn('id_produk', 'id');
        });

        Schema::table('produk', function (Blueprint $table) {
            $table->string('kode_produk')->unique();
            $table->string('kategori');
            $table->text('deskripsi')->nullable();
        });
    }
};
