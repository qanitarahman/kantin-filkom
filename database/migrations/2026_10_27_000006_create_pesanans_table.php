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
            $table->string('nomorPesanan', 20)->unique();         // contoh: PSN-20261005-0015
            $table->unsignedInteger('idMahasiswa');
            $table->unsignedInteger('idKantin');
            $table->dateTime('waktuPesan')->useCurrent();
            // Menunggu Verifikasi | Diterima | Diproses | Selesai | Telah Diambil | Dibatalkan
            $table->string('status', 20)->default('Menunggu Verifikasi');
            $table->integer('totalHarga');
            $table->dateTime('waktuPengambilan')->nullable();     // terisi saat Telah Diambil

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
