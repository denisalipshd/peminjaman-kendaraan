<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    protected $fillable = [
        'nik',
        'nama',
        'no_hp',
        'email',
        'password',
        'alamat',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function pinjamen()
    {
        return $this->hasMany(Pinjaman::class);
    }
}
