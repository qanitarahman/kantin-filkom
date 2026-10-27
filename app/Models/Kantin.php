<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kantin extends Model
{
    protected $table = 'kantins';
    protected $primaryKey = 'idKantin';
    public $timestamps = false;

    protected $fillable = ['idPenjual', 'namaKantin', 'jamBuka', 'jamTutup', 'gambarQris'];

    public function penjual(): BelongsTo
    {
        return $this->belongsTo(PenjualKantin::class, 'idPenjual', 'idPenjual');
    }

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class, 'idKantin', 'idKantin');
    }

    public function menuAktif(): HasMany
    {
        return $this->menus()->where('aktif', true);
    }

    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'idKantin', 'idKantin');
    }

    public function rekaps(): HasMany
    {
        return $this->hasMany(Rekap::class, 'idKantin', 'idKantin');
    }

    // Antrean dapur: pesanan aktif terurut waktu pesan (paling awal di atas)
    public function pesananAktif(): HasMany
    {
        return $this->pesanans()
            ->whereIn('status', [Pesanan::DITERIMA, Pesanan::DIPROSES])
            ->orderBy('waktuPesan');
    }
}
