<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = [
        'nama',
        'alamat',
        'email',
        'no_telepon'
    ];

    // Relasi: 1 pelanggan memiliki banyak pesanan
    public function pesanan()
    {
        return $this->hasMany(Pesanan::class);
    }
}
