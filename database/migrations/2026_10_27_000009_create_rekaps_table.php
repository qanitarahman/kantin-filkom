<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekaps', function (Blueprint $table) {
            $table->increments('idRekap');
            $table->unsignedInteger('idKantin');
            $table->date('tanggal');
            $table->integer('totalPesanan')->default(0);          // hanya pesanan Telah Diambil
            $table->integer('totalPemasukan')->default(0);        // = pemasukanCash + pemasukanQris
            $table->integer('pemasukanCash')->default(0);
            $table->integer('pemasukanQris')->default(0);

            $table->foreign('idKantin')->references('idKantin')->on('kantins');
            $table->unique(['idKantin', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekaps');
    }
};
