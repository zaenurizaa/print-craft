<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cabang extends Model
{
    protected $table = 'cabang';
    protected $primaryKey = 'id_cabang';

    protected $fillable = [
        'nama_cabang',
        'alamat',
        'no_telp',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    public function akun(): HasMany
    {
        return $this->hasMany(Akun::class, 'id_cabang', 'id_cabang');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_cabang', 'id_cabang');
    }
}
