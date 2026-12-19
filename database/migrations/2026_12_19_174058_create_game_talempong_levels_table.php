<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_talempong_levels', function (Blueprint $table) {
            $table->id();
            $table->string('kunci', 60)->unique();
            $table->string('judul', 120);
            $table->unsignedSmallInteger('bpm')->default(100);
            $table->string('tingkat', 20)->default('Mudah'); // Mudah/Sedang/Sulit
            $table->json('pola'); // [{time: detik, lane: 0-3}]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_talempong_levels');
    }
};