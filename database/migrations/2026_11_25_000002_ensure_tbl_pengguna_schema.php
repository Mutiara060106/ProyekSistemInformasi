<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tbl_pengguna')) {
            Schema::create('tbl_pengguna', function (Blueprint $table) {
                $table->increments('id_pengguna');
                $table->string('nama_pengguna', 100);
                $table->string('username', 100)->unique();
                $table->string('email', 191)->nullable()->unique();
                $table->string('role', 30)->default('Owner');
                $table->string('password_hash', 255);
                $table->tinyInteger('status_aktif')->default(1);
                $table->rememberToken();
                $table->unsignedInteger('session_version')->default(1);
            });
        } else {
            Schema::table('tbl_pengguna', function (Blueprint $table) {
                if (!Schema::hasColumn('tbl_pengguna', 'email')) {
                    $table->string('email', 191)->nullable()->unique()->after('username');
                }
                if (!Schema::hasColumn('tbl_pengguna', 'role')) {
                    $table->string('role', 30)->default('Owner')->after('email');
                }
                if (!Schema::hasColumn('tbl_pengguna', 'remember_token')) {
                    $table->rememberToken()->after('status_aktif');
                }
                if (!Schema::hasColumn('tbl_pengguna', 'session_version')) {
                    $table->unsignedInteger('session_version')->default(1)->after('remember_token');
                }
            });
        }

        if (!Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email', 191)->primary();
                $table->string('token', 255);
                $table->timestamp('expires_at')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        } elseif (!Schema::hasColumn('password_reset_tokens', 'expires_at')) {
            Schema::table('password_reset_tokens', function (Blueprint $table) {
                $table->timestamp('expires_at')->nullable()->after('token');
            });
        }
    }

    public function down(): void
    {
        // Pertahankan struktur inti agar data akun existing tidak hilang saat rollback parsial
    }
};
