<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rekap extends Model
{
    protected $table = 'rekaps';
    protected $primaryKey = 'idRekap';
    public $timestamps = false;

    protected $fillable = [
        'idKantin', 'tanggal', 'totalPesanan',
        'totalPemasukan', 'pemasukanCash', 'pemasukanQris',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'totalPesanan' => 'integer',
        'totalPemasukan' => 'integer',
        'pemasukanCash' => 'integer',
        'pemasukanQris' => 'integer',
    ];

    public function kantin(): BelongsTo
    {
        return $this->belongsTo(Kantin::class, 'idKantin', 'idKantin');
    }

    public function rincian(): HasMany
    {
        return $this->hasMany(RincianRekap::class, 'idRekap', 'idRekap');
    }
}
