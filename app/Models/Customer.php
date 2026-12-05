<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $table = 'customer';
    protected $primaryKey = 'id_customer';

    protected $fillable = [
        'nama',
        'no_whatsapp',
        'email',
        'alamat',
        'kategori',
    ];

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_customer', 'id_customer');
    }

    public function isMember(): bool
    {
        return $this->kategori === 'Member';
    }
}
