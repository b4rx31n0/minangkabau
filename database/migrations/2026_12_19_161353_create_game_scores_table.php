<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('session_id', 100)->nullable()->index();
            $table->string('game', 50)->index();
            $table->unsignedInteger('score')->default(0);
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['game', 'user_id']);
            $table->index(['game', 'session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_scores');
    }
};
