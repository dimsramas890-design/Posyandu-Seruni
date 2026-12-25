<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lansias', function (Blueprint $table) {
            $table->id('id_lansia');
            $table->unsignedBigInteger('id_pemeriksaan')->unique();
            $table->decimal('lingkar_perut', 5, 2)->nullable();
            $table->integer('kolesterol')->nullable();
            $table->integer('gula_darah')->nullable();

            $table->foreign('id_pemeriksaan')->references('id_pemeriksaan')->on('pemeriksaans')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lansias');
    }
};
