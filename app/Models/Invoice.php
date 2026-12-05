<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    protected $table = 'invoice';
    protected $primaryKey = 'id_invoice';

    protected $fillable = [
        'id_pesanan',
        'nomor_invoice',
        'tanggal_invoice',
        'file_pdf',
    ];

    protected $casts = [
        'tanggal_invoice' => 'date',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pengiriman(): HasMany
    {
        return $this->hasMany(PengirimanInvoice::class, 'id_invoice', 'id_invoice');
    }

    public static function generateNomorInvoice(): string
    {
        $year = now()->format('Y');
        $last = self::where('nomor_invoice', 'like', "INV-{$year}-%")
            ->orderByDesc('id_invoice')
            ->lockForUpdate()
            ->first();

        $next = $last ? ((int) substr($last->nomor_invoice, -3)) + 1 : 101;
        return sprintf('INV-%s-%03d', $year, $next);
    }
}
