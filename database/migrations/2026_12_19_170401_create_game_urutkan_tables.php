<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_urutkan', function (Blueprint $table) {
            $table->id();
            $table->string('kunci', 80)->unique();
            $table->string('judul', 160);
            $table->string('mode', 20); // timeline | langkah
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('game_urutkan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('set_id')->constrained('game_urutkan')->cascadeOnDelete();
            $table->string('teks', 200);
            $table->unsignedSmallInteger('urutan');
            $table->text('penjelasan')->nullable();
            $table->smallInteger('tahun')->nullable();
            $table->timestamps();

            $table->index(['set_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_urutkan_items');
        Schema::dropIfExists('game_urutkan');
    }
};