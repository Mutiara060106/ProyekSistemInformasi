<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            Schema::hasTable('produk') &&
            !Schema::hasTable('tbl_produk')
        ) {
            Schema::rename('produk', 'tbl_produk');
        }
    }

    public function down(): void
    {
        if (
            Schema::hasTable('tbl_produk') &&
            !Schema::hasTable('produk')
        ) {
            Schema::rename('tbl_produk', 'produk');
        }
    }
};