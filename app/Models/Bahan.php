<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Bahan extends Model
{
    protected $table = 'bahan';
    protected $primaryKey = 'id_bahan';

    protected $fillable = [
        'nama_bahan',
        'gramasi',
    ];

    public function hargaBeliKaos(): HasMany
    {
        return $this->hasMany(HargaBeliKaos::class, 'id_bahan', 'id_bahan');
    }

    public function hargaAktif(): HasOne
    {
        return $this->hasOne(HargaBeliKaos::class, 'id_bahan', 'id_bahan')
            ->where(function ($q) {
                $q->whereNull('tanggal_akhir')
                  ->orWhere('tanggal_akhir', '>=', now()->toDateString());
            })
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id_harga_beli');
    }
}
