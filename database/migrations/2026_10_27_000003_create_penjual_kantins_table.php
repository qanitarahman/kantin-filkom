<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjual_kantins', function (Blueprint $table) {
            $table->increments('idPenjual');
            $table->unsignedInteger('idAkun')->unique();
            $table->string('namaPemilik', 100);
            $table->string('nomorHp', 13);

            $table->foreign('idAkun')->references('idAkun')->on('akuns');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjual_kantins');
    }
};
