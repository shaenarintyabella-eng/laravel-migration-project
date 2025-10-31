<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\Pelanggan::create([
        'nama' => 'Shaena',
        'alamat' => 'Bandung',
        'email' => 'shaena@example.com',
        'no_telepon' => '08123456789'
    ]);

    \App\Models\Produk::create([
        'nama' => 'Parfum Mawar',
        'harga' => 50000,
        'stok' => 20,
        'deskripsi' => 'Wangi bunga mawar segar'
    ]);

    $pesanan = \App\Models\Pesanan::create([
        'tanggal_pesanan' => '2025-01-10',
        'pelanggan_id' => 1,
        'total_harga' => 50000,
        'status' => 'diproses'
    ]);

    \App\Models\DetailPesanan::create([
        'pesanan_id' => $pesanan->id,
        'produk_id' => 1,
        'jumlah' => 1,
        'harga_satuan' => 50000,
        'subtotal' => 50000
    ]);
}

}
