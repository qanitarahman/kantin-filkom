<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->increments('idMenu');
            $table->unsignedInteger('idKantin');
            $table->string('nama', 100);
            $table->integer('harga');
            $table->string('deskripsi', 255);
            $table->string('foto', 255)->nullable();
            $table->string('statusKetersediaan', 10)->default('Tersedia');
            $table->boolean('aktif')->default(true);

            $table->foreign('idKantin')->references('idKantin')->on('kantins');
            $table->index(['idKantin', 'aktif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
