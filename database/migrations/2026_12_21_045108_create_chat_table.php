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
    Schema::create('chat', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('receiver_id')->nullable()->constrained('users')->onDelete('cascade');
        $table->foreignId('admin_id')->nullable()->constrained('users')->onDelete('set null');
        $table->text('pesan')->nullable();
        $table->string('file', 255)->nullable();
        $table->string('file_type', 50)->nullable();
        $table->boolean('is_read')->default(false);
        $table->boolean('dihapus')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat');
    }
};
