<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username', 50)->unique()->after('id');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 50)->default('Pembina/Pelatih')->after('password');
            }
            if (!Schema::hasColumn('users', 'ekskul')) {
                $table->string('ekskul', 100)->default('Semua Ekstrakurikuler')->after('role');
            }
            $table->string('email')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role', 'ekskul']);
        });
    }
};