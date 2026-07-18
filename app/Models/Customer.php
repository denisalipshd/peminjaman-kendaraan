<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'nik',
        'nama',
        'no_hp',
        'alamat',
    ];

    public function pinjamen()
    {
        return $this->hasMany(Pinjaman::class);
    }
}
