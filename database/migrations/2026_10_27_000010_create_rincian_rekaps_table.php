<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rincian_rekaps', function (Blueprint $table) {
            $table->increments('idRincian');
            $table->unsignedInteger('idRekap');
            $table->unsignedInteger('idMenu');
            $table->integer('jumlahTerjual');                     // minimal 1
            $table->integer('pemasukan');                         // jumlahTerjual x harga satuan

            $table->foreign('idRekap')->references('idRekap')->on('rekaps')->cascadeOnDelete();
            $table->foreign('idMenu')->references('idMenu')->on('menus');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rincian_rekaps');
    }
};
