<h1>Data Pesanan</h1>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Pelanggan</th>
        <th>Tanggal</th>
        <th>Status</th>
    </tr>

    @foreach ($pesanan as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->pelanggan->nama }}</td>
        <td>{{ $p->tanggal_pesanan }}</td>
        <td>{{ $p->status }}</td>
    </tr>
    @endforeach
</table>
