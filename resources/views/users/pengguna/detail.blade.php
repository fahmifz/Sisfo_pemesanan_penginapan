<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Penginapan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: white;
        }
        .container {
            width: 600px;
            margin: 40px auto;
        }
        h3 {
            text-align: center;
            margin-bottom: 20px;
        }
        .foto {
            width: 200px;
            height: 150px;
            border: 2px solid black;
            margin-bottom: 10px;
        }
        .foto img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        button {
            border: 2px solid black;
            background: white;
            padding: 6px 15px;
            cursor: pointer;
        }
        .section {
            margin-top: 10px;
        }
        .harga {
            margin-top: 10px;
            font-weight: bold;
        }
        a {
            text-decoration: none;
            color: black;
        }
    </style>
</head>
<body>

<div class="container">

    <h3>Detail penginapan</h3>

    <!-- FOTO -->
    <div class="foto">
        @if ($penginapan->foto)
            <img src="{{ asset('foto_penginapan/'.$penginapan->foto) }}">
        @else
            Tidak ada foto
        @endif
    </div>

    <!-- NAMA -->
    <p><b>{{ $penginapan->nama_penginapan }}</b></p>

    <!-- LOKASI & DESKRIPSI -->
    <p>
        Lokasi : {{ $penginapan->alamat }} <br>
        {{ $penginapan->deskripsi ?? 'Penginapan ini menyediakan fasilitas nyaman dan terjangkau.' }}
    </p>

    <!-- FASILITAS -->
    <div class="section">
        <b>Fasilitas :</b>
        <ul>
            @foreach (explode(',', $penginapan->fasilitas) as $f)
                <li>- {{ trim($f) }}</li>
            @endforeach
        </ul>
    </div>

    <!-- HARGA -->
    <div class="harga">
        Harga : Rp {{ number_format($penginapan->harga_per_malam) }}/Malam
    </div>

    <!-- TOMBOL -->
    <div class="section">
        <form action="/pemesanan" method="get">
            <input type="hidden" name="id" value="{{ $penginapan->id }}">
            <button type="submit">Pesan sekarang</button>
        </form>
    </div>

    <!-- KEMBALI -->
    <div class="section">
        <a href="/users/pengguna/index">
            Kembali ke Daftar penginapan
        </a>
    </div>

</div>

</body>
</html>
