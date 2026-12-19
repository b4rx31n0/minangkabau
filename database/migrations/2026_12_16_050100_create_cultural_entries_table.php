<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cultural_entries', function (Blueprint $table) {
            $table->id();
            $table->string('kategori', 50)->index();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('ringkasan', 500);
            $table->longText('deskripsi');
            $table->json('kata_kunci');
            $table->string('sumber')->nullable();
            $table->timestamps();

            $table->index(['kategori', 'judul']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cultural_entries');
    }
};
