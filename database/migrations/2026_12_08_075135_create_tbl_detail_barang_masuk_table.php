
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tbl_detail_barang_masuk')) {
            Schema::create('tbl_detail_barang_masuk', function (Blueprint $table) {
                $table->id('id_detail_barang_masuk');
                $table->unsignedBigInteger('id_barang_masuk');
                $table->unsignedBigInteger('id_produk');
                $table->integer('jumlah');
                $table->decimal('harga_beli', 12, 2)->default(0);
                $table->decimal('subtotal', 12, 2)->default(0);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_detail_barang_masuk');
    }
};
