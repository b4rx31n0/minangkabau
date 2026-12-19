<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('motifs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->string('kategori'); // songket | ukiran
            $table->string('ringkasan', 300);
            $table->text('deskripsi');
            $table->text('filosofi');
            $table->string('asal')->nullable();
            $table->string('warna_dominan')->nullable();
            $table->string('ilustrasi')->nullable();
            $table->string('letak_penggunaan')->nullable();
            $table->string('fakta_unik', 500)->nullable();
            $table->timestamps();

            $table->index('kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motifs');
    }
};
