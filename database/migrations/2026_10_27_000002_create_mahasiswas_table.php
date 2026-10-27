<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->increments('idMahasiswa');
            $table->unsignedInteger('idAkun')->unique();
            $table->string('nama', 100);
            $table->string('nomorHp', 13);

            $table->foreign('idAkun')->references('idAkun')->on('akuns');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};
