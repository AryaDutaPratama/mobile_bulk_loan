<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // PERBAIKAN: Menentukan nama kolom 'user_id' secara eksplisit sebagai Primary Key dari tabel 'users'
            $table->foreignId('user_id')
                  ->constrained(table: 'users', column: 'user_id')
                  ->onDelete('cascade');

            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false); // 0 = belum dibaca, 1 = sudah dibaca
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};