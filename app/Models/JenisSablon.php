<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSablon extends Model
{
    protected $table = 'jenis_sablon';
    protected $primaryKey = 'id_jenis_sablon';

    protected $fillable = [
        'nama_sablon',
        'area_cetak',
        'tarif',
    ];
}
