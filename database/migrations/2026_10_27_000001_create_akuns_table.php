<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('akuns', function (Blueprint $table) {
            $table->increments('idAkun');
            $table->string('email', 100)->unique();
            $table->string('kataSandiHash', 255);
            $table->string('peran', 10);
            $table->integer('jumlahGagalLogin')->default(0);
            $table->dateTime('waktuKunci')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('akuns');
    }
};
