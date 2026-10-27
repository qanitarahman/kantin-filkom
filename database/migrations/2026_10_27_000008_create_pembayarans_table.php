<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->increments('idPembayaran');
            $table->unsignedInteger('idPesanan')->unique();
            $table->string('metode', 5);                          // Cash | QRIS
            $table->string('statusPembayaran', 15)->default('Belum Dibayar'); // Belum Dibayar | Dibayar
            $table->string('buktiPembayaran', 255)->nullable();   // wajib terisi jika QRIS
            $table->dateTime('waktuUnggah')->nullable();
            $table->dateTime('waktuKonfirmasi')->nullable();

            $table->foreign('idPesanan')->references('idPesanan')->on('pesanans')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
