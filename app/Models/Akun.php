<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Akun extends Authenticatable
{
    use Notifiable;

    protected $table = 'akun';
    protected $primaryKey = 'id_akun';

    protected $fillable = [
        'id_cabang',
        'nama',
        'email',
        'username',
        'password_hash',
        'peran',
        'status',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'id_cabang', 'id_cabang');
    }

    public function isOwner(): bool
    {
        return $this->peran === 'Owner';
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'Admin';
    }

    public function isAktif(): bool
    {
        return $this->status === 'Aktif';
    }
}
