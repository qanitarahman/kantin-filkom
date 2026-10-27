<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RincianRekap extends Model
{
    protected $table = 'rincian_rekaps';
    protected $primaryKey = 'idRincian';
    public $timestamps = false;

    protected $fillable = ['idRekap', 'idMenu', 'jumlahTerjual', 'pemasukan'];

    protected $casts = [
        'jumlahTerjual' => 'integer',
        'pemasukan' => 'integer',
    ];

    public function rekap(): BelongsTo
    {
        return $this->belongsTo(Rekap::class, 'idRekap', 'idRekap');
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'idMenu', 'idMenu');
    }

    public function getNamaMenu(): string
    {
        return $this->menu->nama;
    }
}
