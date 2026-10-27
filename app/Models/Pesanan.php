<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    public const MENUNGGU_VERIFIKASI = 'Menunggu Verifikasi';
    public const DITERIMA = 'Diterima';
    public const DIPROSES = 'Diproses';
    public const SELESAI = 'Selesai';
    public const TELAH_DIAMBIL = 'Telah Diambil';
    public const DIBATALKAN = 'Dibatalkan';

    protected $table = 'pesanans';
    protected $primaryKey = 'idPesanan';
    public $timestamps = false;

    protected $fillable = [
        'nomorPesanan', 'idMahasiswa', 'idKantin', 'waktuPesan',
        'status', 'totalHarga', 'waktuPengambilan',
    ];

    protected $casts = [
        'waktuPesan' => 'datetime',
        'waktuPengambilan' => 'datetime',
        'totalHarga' => 'integer',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'idMahasiswa', 'idMahasiswa');
    }

    public function kantin(): BelongsTo
    {
        return $this->belongsTo(Kantin::class, 'idKantin', 'idKantin');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ItemPesanan::class, 'idPesanan', 'idPesanan');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'idPesanan', 'idPesanan');
    }

    public function hitungTotal(): int
    {
        return (int) $this->items()->get()->sum(fn (ItemPesanan $i) => $i->hitungSubtotal());
    }

    public function adaItemTidakTersedia(): bool
    {
        return $this->items()->where('statusItem', ItemPesanan::TIDAK_TERSEDIA)->exists();
    }

    public function ubahStatus(string $statusBaru): bool
    {
        $data = ['status' => $statusBaru];

        if ($statusBaru === self::TELAH_DIAMBIL) {
            $data['waktuPengambilan'] = now();
        }

        return $this->update($data);
    }

    public function batalkan(): void
    {
        $this->ubahStatus(self::DIBATALKAN);
    }
}
