<h1>Data Produk</h1>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Stok</th>
    </tr>

    @foreach ($produk as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->nama }}</td>
        <td>{{ $p->harga }}</td>
        <td>{{ $p->stok }}</td>
    </tr>
    @endforeach
</table>
