<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    public const TERSEDIA = 'Tersedia';
    public const HABIS = 'Habis';

    protected $table = 'menus';
    protected $primaryKey = 'idMenu';
    public $timestamps = false;

    protected $fillable = ['idKantin', 'nama', 'harga', 'deskripsi', 'foto', 'statusKetersediaan', 'aktif'];

    protected $casts = [
        'harga' => 'integer',
        'aktif' => 'boolean',
    ];

    public function kantin(): BelongsTo
    {
        return $this->belongsTo(Kantin::class, 'idKantin', 'idKantin');
    }

    public function itemPesanans(): HasMany
    {
        return $this->hasMany(ItemPesanan::class, 'idMenu', 'idMenu');
    }

    public function apakahTersedia(): bool
    {
        return $this->aktif && $this->statusKetersediaan === self::TERSEDIA;
    }

    public function ubahKetersediaan(string $status): void
    {
        $this->update(['statusKetersediaan' => $status]);
    }

    // "Hapus" menu = nonaktifkan agar riwayat pesanan tetap valid
    public function hapus(): bool
    {
        return $this->update(['aktif' => false]);
    }

    public function hitungJumlahTerjual(): int
    {
        return (int) $this->itemPesanans()
            ->whereHas('pesanan', fn ($q) => $q->where('status', Pesanan::TELAH_DIAMBIL))
            ->sum('jumlah');
    }
}
