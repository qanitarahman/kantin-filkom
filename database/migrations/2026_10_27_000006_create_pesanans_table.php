<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->increments('idPesanan');
            $table->string('nomorPesanan', 20)->unique();
            $table->unsignedInteger('idMahasiswa');
            $table->unsignedInteger('idKantin');
            $table->dateTime('waktuPesan')->useCurrent();
            $table->string('status', 20)->default('Menunggu Verifikasi');
            $table->integer('totalHarga');
            $table->dateTime('waktuPengambilan')->nullable();

            $table->foreign('idMahasiswa')->references('idMahasiswa')->on('mahasiswas');
            $table->foreign('idKantin')->references('idKantin')->on('kantins');
            $table->index(['idKantin', 'status', 'waktuPesan']);  // antrean dapur & rekap
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
