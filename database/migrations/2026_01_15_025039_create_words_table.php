<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('words', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel languages
            $table->foreignId('language_id')->constrained()->onDelete('cascade');
            $table->string('word'); // Bahasa Daerah
            $table->text('meaning'); // Bahasa Indonesia
            $table->text('example_sentence')->nullable(); // Contoh Kalimat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('words');
    }
};