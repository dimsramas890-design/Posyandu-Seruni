<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ibu_hamils', function (Blueprint $table) {
            $table->id('id_ibu_hamil');
            $table->unsignedBigInteger('id_pemeriksaan')->unique();
            $table->decimal('lingkar_lengan_atas', 5, 2)->nullable();
            $table->integer('usia_kehamilan')->nullable();
            $table->decimal('tinggi_fundus_uteri', 5, 2)->nullable();
            $table->integer('denyut_jantung_janin')->nullable();
            $table->date('HPHT')->nullable();
            $table->date('HPL')->nullable();

            $table->foreign('id_pemeriksaan')->references('id_pemeriksaan')->on('pemeriksaans')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ibu_hamils');
    }
};
