<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'nomor_pesanan',
        'id_customer',
        'id_cabang',
        'id_bahan',
        'id_ukuran',
        'id_jenis_sablon',
        'titik_sablon',
        'jumlah',
        'harga_dasar',
        'margin_persen',
        'potongan',
        'total_harga',
        'tanggal_pesan',
        'deadline',
        'status_pesanan',
        'status_pembayaran',
        'sisa_piutang',
        'file_desain',
        'catatan_desain',
    ];

    protected $casts = [
        'tanggal_pesan' => 'date',
        'deadline' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'id_customer', 'id_customer');
    }

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'id_cabang', 'id_cabang');
    }

    public function bahan(): BelongsTo
    {
        return $this->belongsTo(Bahan::class, 'id_bahan', 'id_bahan');
    }

    public function ukuran(): BelongsTo
    {
        return $this->belongsTo(Ukuran::class, 'id_ukuran', 'id_ukuran');
    }

    public function jenisSablon(): BelongsTo
    {
        return $this->belongsTo(JenisSablon::class, 'id_jenis_sablon', 'id_jenis_sablon');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }

    public function pengadaanKaos(): HasMany
    {
        return $this->hasMany(PengadaanKaos::class, 'id_pesanan', 'id_pesanan');
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class, 'id_pesanan', 'id_pesanan');
    }

    public static function generateNomorPesanan(): string
    {
        $year = now()->format('Y');
        $last = self::where('nomor_pesanan', 'like', "ORD-{$year}-%")
            ->orderByDesc('id_pesanan')
            ->lockForUpdate()
            ->first();

        $next = $last ? ((int) substr($last->nomor_pesanan, -3)) + 1 : 101;
        return sprintf('ORD-%s-%03d', $year, $next);
    }
}
