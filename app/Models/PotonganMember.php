<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PotonganMember extends Model
{
    protected $table = 'potongan_member';
    protected $primaryKey = 'id_potongan';

    protected $fillable = [
        'batas_min_nilai_pesanan',
        'persentase_potongan',
        'tanggal_mulai',
        'tanggal_akhir',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_akhir' => 'date',
    ];

    public static function aktifUntukNilai(int $nilaiPesanan): ?self
    {
        $today = now()->toDateString();

        return self::where('batas_min_nilai_pesanan', '<=', $nilaiPesanan)
            ->where('tanggal_mulai', '<=', $today)
            ->where(function ($q) use ($today) {
                $q->whereNull('tanggal_akhir')
                  ->orWhere('tanggal_akhir', '>=', $today);
            })
            ->orderByDesc('batas_min_nilai_pesanan')
            ->first();
    }
}
