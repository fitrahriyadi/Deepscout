<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->id();
            $table->integer('kedalaman'); // contoh: 60, 100, 10927
            $table->string('nama'); // contoh: Paus Orca
            $table->text('fakta'); // penjelasan saat di-klik
            $table->string('ikon_emoji'); // emoji untuk render cepat
            $table->integer('zona'); // 1, 2, 3, atau 4 untuk keperluan kuis
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};