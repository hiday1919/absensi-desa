<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('jabatan')->nullable()->after('name');
            $table->string('role')->default('pegawai')->after('password'); // admin | pegawai
            $table->string('qr_token')->unique()->nullable()->after('role');
            $table->string('device_id')->nullable()->after('qr_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['jabatan', 'role', 'qr_token', 'device_id']);
        });
    }
};