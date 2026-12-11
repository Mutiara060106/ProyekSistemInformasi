
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tbl_barang_masuk')) {
            Schema::create('tbl_barang_masuk', function (Blueprint $table) {
                $table->id('id_barang_masuk');
                $table->string('nomor_nota', 50);
                $table->date('tanggal_masuk');
                $table->string('nama_supplier', 100);
                $table->unsignedBigInteger('id_pengguna')->nullable();
                $table->dateTime('dibuat_pada')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_barang_masuk');
    }
};
