public function up(): void
{
    Schema::table('tbl_produk', function (Blueprint $table) {
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::table('tbl_produk', function (Blueprint $table) {
        $table->dropTimestamps();
    });
}