<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Pemesanan</title>
</head>
<body>

<h3>Status Pemesanan Saya</h3>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Check-in</th>
        <th>Check-out</th>
        <th>Total Harga</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach ($data as $row)
    <tr>
        <td>{{ $row->id }}</td>
        <td>{{ $row->tanggal_checkin }}</td>
        <td>{{ $row->tanggal_checkout }}</td>
        <td>Rp {{ number_format($row->total_harga) }}</td>
        <td>{{ $row->status }}</td>
        <td>
            @if ($row->status == 'Pending')
                <a href="/pemesanan/batal/{{ $row->id }}">Batalkan</a>
            @else
                -
            @endif
        </td>
    </tr>
    @endforeach
</table>

<br>
<a href="/dashboard-user">Kembali ke Dashboard</a>

</body>
</html>
