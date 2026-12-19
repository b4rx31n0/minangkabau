<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_cerita', function (Blueprint $table) {
            $table->id();
            $table->string('kunci', 80)->unique();
            $table->string('judul', 160);
            $table->text('ringkasan')->nullable();
            $table->timestamps();
        });

        Schema::create('game_cerita_nodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cerita_id')->constrained('game_cerita')->cascadeOnDelete();
            $table->string('kode', 60);
            $table->text('teks');
            $table->json('pilihan')->nullable(); // [{teks, tujuan}]
            $table->boolean('is_ending')->default(false);
            $table->string('nilai_budaya', 255)->nullable();
            $table->timestamps();

            $table->unique(['cerita_id', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_cerita_nodes');
        Schema::dropIfExists('game_cerita');
    }
};