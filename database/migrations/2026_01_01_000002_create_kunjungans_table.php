<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungans', function (Blueprint $table) {
            $table->id('id_kunjungan');
            $table->unsignedBigInteger('id_pasien');
            $table->date('tgl_kunjungan');
            $table->enum('poli', ['Balita', 'Ibu Hamil', 'Lansia']);
            $table->string('no_antrian', 20);
            $table->enum('status', [
                'Menunggu Pengukuran',
                'Sedang Diukur',
                'Menunggu Bidan',
                'Sedang Ditinjau',
                'Selesai',
                'Batal',
            ])->default('Menunggu Pengukuran');
            $table->timestamps();

            $table->foreign('id_pasien')->references('id_pasien')->on('pasiens')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungans');
    }
};
