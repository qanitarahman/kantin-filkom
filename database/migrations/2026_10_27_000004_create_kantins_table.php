<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kantins', function (Blueprint $table) {
            $table->increments('idKantin');
            $table->unsignedInteger('idPenjual')->unique();
            $table->string('namaKantin', 100);
            $table->time('jamBuka');
            $table->time('jamTutup');                             // harus > jamBuka (validasi di aplikasi)
            $table->string('gambarQris', 255);                    // JPG/PNG maks. 2 MB

            $table->foreign('idPenjual')->references('idPenjual')->on('penjual_kantins');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kantins');
    }
};
