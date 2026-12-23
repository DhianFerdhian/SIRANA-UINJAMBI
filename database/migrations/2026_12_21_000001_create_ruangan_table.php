<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ruangan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ruangan', 100);
            $table->integer('kapasitas')->nullable();
            $table->string('lokasi', 150)->nullable();
            $table->enum('status', ['tersedia', 'maintenance'])->default('tersedia');
            $table->string('foto', 255)->nullable();
            $table->boolean('khusus_pejabat')->default(false);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ruangan');
    }
};