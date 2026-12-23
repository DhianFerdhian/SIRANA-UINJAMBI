<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('peminjaman', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('ruangan_id')->nullable()->constrained('ruangan')->onDelete('set null');
        $table->foreignId('barang_id')->nullable()->constrained('barang')->onDelete('set null');
        $table->integer('jumlah_barang')->default(0);
        $table->date('tanggal');
        $table->date('tanggal_selesai')->nullable();
        $table->time('jam_mulai');
        $table->time('jam_selesai');
        $table->text('keperluan')->nullable();
        $table->string('organisasi', 100)->nullable();
        $table->string('surat', 255)->nullable();
        $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
        $table->enum('status_pengembalian', ['belum', 'sudah'])->default('belum');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
