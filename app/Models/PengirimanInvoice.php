<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengirimanInvoice extends Model
{
    protected $table = 'pengiriman_invoice';
    protected $primaryKey = 'id_pengiriman';

    protected $fillable = [
        'id_invoice',
        'channel',
        'tujuan',
        'status_kirim',
        'waktu_kirim',
    ];

    protected $casts = [
        'waktu_kirim' => 'datetime',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'id_invoice', 'id_invoice');
    }
}
