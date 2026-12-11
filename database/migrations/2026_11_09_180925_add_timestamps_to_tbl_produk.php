
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tbl_produk')) {

            if (!Schema::hasColumn('tbl_produk', 'created_at')) {
                Schema::table('tbl_produk', function (Blueprint $table) {
                    $table->timestamp('created_at')->nullable();
                });
            }

            if (!Schema::hasColumn('tbl_produk', 'updated_at')) {
                Schema::table('tbl_produk', function (Blueprint $table) {
                    $table->timestamp('updated_at')->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom timestamp agar data yang sudah ada tetap aman.
    }
};
