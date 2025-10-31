<h1>Detail Pesanan</h1>

<table border="1">
    <tr>
        <th>ID</th>
        <th>ID Pesanan</th>
        <th>Produk</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
    </tr>

    @foreach ($detail as $d)
    <tr>
        <td>{{ $d->id }}</td>
        <td>{{ $d->pesanan_id }}</td>
        <td>{{ $d->produk->nama }}</td>
        <td>{{ $d->jumlah }}</td>
        <td>{{ $d->subtotal }}</td>
    </tr>
    @endforeach
</table>
