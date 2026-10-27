<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    public const CASH = 'Cash';
    public const QRIS = 'QRIS';

    public const BELUM_DIBAYAR = 'Belum Dibayar';
    public const DIBAYAR = 'Dibayar';

    protected $table = 'pembayarans';
    protected $primaryKey = 'idPembayaran';
    public $timestamps = false;

    protected $fillable = [
        'idPesanan', 'metode', 'statusPembayaran',
        'buktiPembayaran', 'waktuUnggah', 'waktuKonfirmasi',
    ];

    protected $casts = [
        'waktuUnggah' => 'datetime',
        'waktuKonfirmasi' => 'datetime',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'idPesanan', 'idPesanan');
    }

    public function simpanBukti(string $path): bool
    {
        return $this->update(['buktiPembayaran' => $path, 'waktuUnggah' => now()]);
    }

    public function konfirmasi(): bool
    {
        return $this->update(['statusPembayaran' => self::DIBAYAR, 'waktuKonfirmasi' => now()]);
    }

    public function apakahDibayar(): bool
    {
        return $this->statusPembayaran === self::DIBAYAR;
    }
}
