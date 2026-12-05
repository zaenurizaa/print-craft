<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengadaanKaos extends Model
{
    protected $table = 'pengadaan_kaos';
    protected $primaryKey = 'id_pengadaan';

    protected $fillable = [
        'nomor_po',
        'id_pesanan',
        'id_harga_beli',
        'pemasok',
        'jumlah',
        'tanggal_pengadaan',
        'status_pengadaan',
    ];

    protected $casts = [
        'tanggal_pengadaan' => 'date',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function hargaBeli(): BelongsTo
    {
        return $this->belongsTo(HargaBeliKaos::class, 'id_harga_beli', 'id_harga_beli');
    }

    public static function generateNomorPo(): string
    {
        $year = now()->format('Y');
        $last = self::where('nomor_po', 'like', "PO-{$year}-%")
            ->orderByDesc('id_pengadaan')
            ->lockForUpdate()
            ->first();

        $next = $last ? ((int) substr($last->nomor_po, -3)) + 1 : 1;
        return sprintf('PO-%s-%03d', $year, $next);
    }
}
