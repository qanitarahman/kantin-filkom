<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_pesanans', function (Blueprint $table) {
            $table->increments('idItem');
            $table->unsignedInteger('idPesanan');
            $table->unsignedInteger('idMenu');
            $table->unsignedTinyInteger('jumlah');                // 1-20
            $table->integer('hargaSatuan');                       // salinan harga menu saat dipesan
            // Belum Diperiksa | Tersedia | Tidak Tersedia
            $table->string('statusItem', 15)->default('Belum Diperiksa');

            $table->foreign('idPesanan')->references('idPesanan')->on('pesanans')->cascadeOnDelete();
            $table->foreign('idMenu')->references('idMenu')->on('menus');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_pesanans');
    }
};
