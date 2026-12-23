<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email', 100)->nullable()->after('username');
            $table->string('nim', 30)->nullable()->after('email');
            $table->string('no_hp', 30)->nullable()->after('nim');
            $table->string('organisasi', 100)->nullable()->after('no_hp');
            $table->string('kartu_identitas', 255)->nullable()->after('organisasi');
            $table->text('alamat')->nullable()->after('kartu_identitas');
            $table->enum('kategori_peminjam', ['mahasiswa', 'pejabat'])->default('mahasiswa')->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'email',
                'nim',
                'no_hp',
                'organisasi',
                'kartu_identitas',
                'alamat',
                'kategori_peminjam',
            ]);
        });
    }
};