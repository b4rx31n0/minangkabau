<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_tebak_kato', function (Blueprint $table) {
            $table->id();
            $table->string('kata', 5)->unique();
            $table->string('arti', 255);
            $table->text('contoh')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_tebak_kato');
    }
};