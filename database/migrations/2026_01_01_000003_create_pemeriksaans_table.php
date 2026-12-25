<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id('id_pemeriksaan');
            $table->unsignedBigInteger('id_kunjungan')->unique();
            $table->dateTime('tgl_pemeriksaan')->nullable();
            $table->text('subjektif')->nullable();
            $table->text('objek')->nullable();
            $table->text('assessment')->nullable();
            $table->text('planning')->nullable();
            $table->decimal('tinggi_badan', 5, 2)->nullable();
            $table->decimal('berat_badan', 5, 2)->nullable();
            $table->integer('diastolik')->nullable();
            $table->integer('sistolik')->nullable();
            $table->decimal('suhu_tubuh', 4, 1)->nullable();
            $table->integer('denyut_nadi')->nullable();
            $table->timestamps();

            $table->foreign('id_kunjungan')->references('id_kunjungan')->on('kunjungans')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};
