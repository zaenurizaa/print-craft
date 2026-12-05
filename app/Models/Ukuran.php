<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ukuran extends Model
{
    protected $table = 'ukuran';
    protected $primaryKey = 'id_ukuran';

    protected $fillable = [
        'nama_ukuran',
        'biaya_tambahan',
    ];
}
