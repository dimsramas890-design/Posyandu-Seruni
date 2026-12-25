<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('balitas', function (Blueprint $table) {
            $table->id('id_balita');
            $table->unsignedBigInteger('id_pemeriksaan')->unique();
            $table->decimal('lingkar_kepala', 5, 2)->nullable();
            $table->decimal('panjang_badan', 5, 2)->nullable();

            $table->foreign('id_pemeriksaan')->references('id_pemeriksaan')->on('pemeriksaans')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('balitas');
    }
};
