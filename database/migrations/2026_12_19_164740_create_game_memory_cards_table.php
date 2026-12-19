<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_memory_cards', function (Blueprint $table) {
            $table->id();
            $table->string('kunci', 80)->unique();
            $table->string('nama', 120);
            $table->string('gambar', 255); // path gambar/asset atau emoji sementara
            $table->text('fakta');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_memory_cards');
    }
};