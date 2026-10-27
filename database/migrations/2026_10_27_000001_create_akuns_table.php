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
            $table->string('kataSandiHash', 255);                 // bcrypt
            $table->string('peran', 10);                          // Mahasiswa | Penjual
            $table->integer('jumlahGagalLogin')->default(0);
            $table->dateTime('waktuKunci')->nullable();           // terisi saat 5x gagal login
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('akuns');
    }
};
