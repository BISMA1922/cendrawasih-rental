<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Portal pelanggan:
 *  - pelanggan bisa punya akun login (email + password)
 *  - pemesanan mencatat sumbernya (admin / online) dan catatan dari admin (mis. alasan ditolak)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelanggan', function (Blueprint $table) {
            $table->string('password')->nullable()->after('no_sim');
            $table->rememberToken()->after('password');
            $table->unique('email');
        });

        Schema::table('pemesanan', function (Blueprint $table) {
            $table->string('sumber', 10)->default('admin')->after('status'); // admin, online
            $table->text('catatan_admin')->nullable()->after('catatan');
        });
    }

    public function down(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->dropColumn(['sumber', 'catatan_admin']);
        });

        Schema::table('pelanggan', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->dropColumn(['password', 'remember_token']);
        });
    }
};
