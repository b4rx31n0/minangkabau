<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_lengkapi_pepatah', function (Blueprint $table) {
            $table->id();
            $table->string('kunci', 120)->unique();
            $table->text('kalimat'); // gunakan "____" sebagai tempat kata hilang
            $table->string('kata_hilang', 100);
            $table->json('pilihan'); // 4 pilihan jawaban
            $table->text('arti');
            $table->string('kategori', 60)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_lengkapi_pepatah');
    }
};