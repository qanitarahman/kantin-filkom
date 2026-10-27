<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Akun extends Authenticatable
{
    public const PERAN_MAHASISWA = 'Mahasiswa';
    public const PERAN_PENJUAL = 'Penjual';

    public const MAKS_GAGAL_LOGIN = 5;
    public const DURASI_KUNCI_MENIT = 15;

    protected $table = 'akuns';
    protected $primaryKey = 'idAkun';
    public $timestamps = false;

    protected $fillable = ['email', 'kataSandiHash', 'peran', 'jumlahGagalLogin', 'waktuKunci'];

    protected $hidden = ['kataSandiHash'];

    protected $casts = [
        'kataSandiHash' => 'hashed',
        'jumlahGagalLogin' => 'integer',
        'waktuKunci' => 'datetime',
    ];

    // Autentikasi memakai kolom kataSandiHash, bukan "password"
    public function getAuthPassword()
    {
        return $this->kataSandiHash;
    }

    public function getAuthPasswordName()
    {
        return 'kataSandiHash';
    }

    // Tabel akuns tidak punya kolom remember_token
    public function getRememberTokenName()
    {
        return '';
    }

    public function mahasiswa(): HasOne
    {
        return $this->hasOne(Mahasiswa::class, 'idAkun', 'idAkun');
    }

    public function penjualKantin(): HasOne
    {
        return $this->hasOne(PenjualKantin::class, 'idAkun', 'idAkun');
    }

    public function apakahTerkunci(): bool
    {
        return $this->waktuKunci !== null
            && $this->waktuKunci->copy()->addMinutes(self::DURASI_KUNCI_MENIT)->isFuture();
    }

    public function catatGagalLogin(): void
    {
        $this->jumlahGagalLogin++;

        if ($this->jumlahGagalLogin >= self::MAKS_GAGAL_LOGIN) {
            $this->waktuKunci = now();
        }

        $this->save();
    }

    public function resetGagalLogin(): void
    {
        $this->forceFill(['jumlahGagalLogin' => 0, 'waktuKunci' => null])->save();
    }
}
