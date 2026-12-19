<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_pasang_peta', function (Blueprint $table) {
            $table->id();
            $table->string('kunci', 80)->unique();
            $table->string('nama', 120);
            $table->string('tipe', 30); // luhak|kota|danau|situs
            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);
            $table->text('fakta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_pasang_peta');
    }
};