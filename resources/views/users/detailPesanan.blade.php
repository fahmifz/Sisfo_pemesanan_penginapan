<!DOCTYPE html>
<html>
<head>
    <title>Detail Penginapan</title>
</head>
<body>

<h3>Detail Penginapan</h3>

<p><b>Nama:</b> {{ $penginapan->nama_penginapan }}</p>
<p><b>Alamat:</b> {{ $penginapan->alamat }}</p>
<p><b>Harga / Malam:</b> Rp {{ number_format($penginapan->harga_per_malam) }}</p>

<hr>

<h4>Form Pemesanan</h4>

<form action="/pemesanan/store" method="POST">
    @csrf

    <!-- ID penginapan -->
    <input type="hidden" name="penginapan_id" value="{{ $penginapan->id }}">

    <label>Tanggal Check-in</label><br>
    <input type="date" name="tanggal_checkin" required><br><br>

    <label>Tanggal Check-out</label><br>
    <input type="date" name="tanggal_checkout" required><br><br>

    <label>Total Harga</label><br>
    <input type="number" name="total_harga" required><br><br>

    <button type="submit">Pesan Sekarang</button>
</form>

<br>
<a href="/penginapan">⬅ Kembali</a>

</body>
</html>
