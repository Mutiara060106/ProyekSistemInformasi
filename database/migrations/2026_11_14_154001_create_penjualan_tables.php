<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('tbl_penjualan')) {
            Schema::create('tbl_penjualan', function (Blueprint $table) {
                $table->id('id_penjualan');
                $table->string('nomor_transaksi', 50)->unique();
                $table->date('tanggal_penjualan');
                $table->decimal('total_harga', 15, 2)->default(0);
                $table->unsignedBigInteger('id_pengguna')->nullable();
                $table->dateTime('dibuat_pada')->useCurrent();
            });
        }

        if (!Schema::hasTable('tbl_detail_penjualan')) {
            Schema::create('tbl_detail_penjualan', function (Blueprint $table) {
                $table->id('id_detail_penjualan');
                $table->unsignedBigInteger('id_penjualan');
                $table->unsignedBigInteger('id_produk');
                $table->integer('jumlah')->default(1);
                $table->decimal('harga_jual', 15, 2)->default(0);
                $table->decimal('subtotal', 15, 2)->default(0);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_detail_penjualan');
        Schema::dropIfExists('tbl_penjualan');
    }
};
