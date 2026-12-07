<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tbl_pengguna')) {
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

            // Isi email placeholder & role untuk akun Owner existing yang belum punya email
            $existingUsers = DB::table('tbl_pengguna')->whereNull('email')->get();
            foreach ($existingUsers as $u) {
                $placeholder = $u->id_pengguna == 1
                    ? 'owner@sinarsejahtera.local'
                    : 'owner' . $u->id_pengguna . '@sinarsejahtera.local';

                DB::table('tbl_pengguna')
                    ->where('id_pengguna', $u->id_pengguna)
                    ->update([
                        'email' => $placeholder,
                        'role' => $u->role ?? 'Owner',
                    ]);
            }
        }

        if (!Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email', 191)->primary();
                $table->string('token', 255);
                $table->timestamp('expires_at')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }

        if (!Schema::hasTable('sessions')) {
            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('password_reset_tokens')) {
            Schema::dropIfExists('password_reset_tokens');
        }

        if (Schema::hasTable('tbl_pengguna')) {
            Schema::table('tbl_pengguna', function (Blueprint $table) {
                foreach (['session_version', 'remember_token', 'role', 'email'] as $col) {
                    if (Schema::hasColumn('tbl_pengguna', $col)) {
                        if ($col === 'email') {
                            $table->dropUnique(['email']);
                        }
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
