<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'tanggal_pesanan',
        'pelanggan_id',
        'total_harga',
        'status'
    ];

    // Relasi: banyak pesanan dimiliki 1 pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    // Relasi: 1 pesanan memiliki banyak detail pesanan
    public function detail()
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }
}
