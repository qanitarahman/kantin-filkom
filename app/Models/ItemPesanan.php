<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemPesanan extends Model
{
    public const BELUM_DIPERIKSA = 'Belum Diperiksa';
    public const TERSEDIA = 'Tersedia';
    public const TIDAK_TERSEDIA = 'Tidak Tersedia';

    protected $table = 'item_pesanans';
    protected $primaryKey = 'idItem';
    public $timestamps = false;

    protected $fillable = ['idPesanan', 'idMenu', 'jumlah', 'hargaSatuan', 'statusItem'];

    protected $casts = [
        'jumlah' => 'integer',
        'hargaSatuan' => 'integer',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'idPesanan', 'idPesanan');
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'idMenu', 'idMenu');
    }

    public function hitungSubtotal(): int
    {
        return $this->jumlah * $this->hargaSatuan;
    }

    public function tandaiTersedia(): void
    {
        $this->update(['statusItem' => self::TERSEDIA]);
    }

    public function tandaiTidakTersedia(): void
    {
        $this->update(['statusItem' => self::TIDAK_TERSEDIA]);
    }
}
