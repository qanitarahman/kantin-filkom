<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PenjualKantin extends Model
{
    protected $table = 'penjual_kantins';
    protected $primaryKey = 'idPenjual';
    public $timestamps = false;

    protected $fillable = ['idAkun', 'namaPemilik', 'nomorHp'];

    public function akun(): BelongsTo
    {
        return $this->belongsTo(Akun::class, 'idAkun', 'idAkun');
    }

    public function kantin(): HasOne
    {
        return $this->hasOne(Kantin::class, 'idPenjual', 'idPenjual');
    }
}
