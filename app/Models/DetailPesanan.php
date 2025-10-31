<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';

    protected $fillable = [
        'pesanan_id',
        'produk_id',
        'jumlah',
        'harga_satuan',
        'subtotal'
    ];

    // Relasi: detail pesanan milik 1 pesanan
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    // Relasi: detail pesanan milik 1 produk
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
