<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswas';
    protected $primaryKey = 'idMahasiswa';
    public $timestamps = false;

    protected $fillable = ['idAkun', 'nama', 'nomorHp'];

    public function akun(): BelongsTo
    {
        return $this->belongsTo(Akun::class, 'idAkun', 'idAkun');
    }

    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'idMahasiswa', 'idMahasiswa');
    }
}
