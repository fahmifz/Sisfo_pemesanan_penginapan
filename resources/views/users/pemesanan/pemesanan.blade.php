<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pemesanan Penginapan</title>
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
        .info {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        .foto {
            width: 120px;
            height: 120px;
            border: 2px solid black;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .foto span {
            font-size: 12px;
        }
        input {
            width: 100%;
            padding: 6px;
            border: 2px solid black;
        }
        .row {
            margin-bottom: 15px;
        }
        .inline {
            display: flex;
            gap: 15px;
        }
        button {
            border: 2px solid black;
            background: white;
            padding: 6px 15px;
            cursor: pointer;
        }
        .total {
            margin-top: 10px;
            font-weight: bold;
        }
        a {
            display: block;
            margin-top: 10px;
            color: black;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">

    <h3>Form Pemesanan Penginapan</h3>

    <!-- INFO PENGINAPAN -->
    <div class="info">
        <div class="foto">
    @if($penginapan && $penginapan->foto)
        <img src="{{ asset('foto_penginapan/'.$penginapan->foto) }}"
             style="width:100%;height:100%;object-fit:cover;">
    @else
        <span>Tidak ada foto</span>
    @endif
</div>

        <div>
            <p><b>{{ $penginapan->nama_penginapan ?? 'Penginapan Deby' }}</b></p>
            <p>Lokasi : {{ $penginapan->alamat ?? 'Jl Dirgantara No.24' }}</p>
            <p>Harga : Rp {{ number_format($penginapan->harga_per_malam ?? 350000) }}/Malam</p>
        </div>
    </div>

    <form action="/pemesanan/simpan" method="POST">
        @csrf
        <input type="hidden" name="penginapan_id" value="{{ $id_penginapan }}">

        <!-- NAMA -->
        <div class="row">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>
        </div>

        <!-- EMAIL -->
        <div class="row">
            <label>Email</label>
            <input type="text" value="{{ session('email') }}" readonly>
        </div>


        <!-- NO TELP & CHECKOUT -->
        <div class="row inline">
            <div style="flex:1">
                <label>No.Telepon</label>
                <input type="text" name="telepon" required>
            </div>
            <div style="flex:1">
                <label>Check-in</label>
                <input type="date" name="tanggal_checkin" required>
            </div>
            <div style="flex:1">
                <label>Check-out</label>
                <input type="date" name="tanggal_checkout" required>
            </div>
        </div>

        <!-- JUMLAH TAMU -->
        <div class="row">
            <label>Jumlah tamu</label>
            <input type="number" name="jumlah_tamu" min="1" required>
        </div>

        <!-- TOTAL -->
        <div class="total">
            Total sewa<br>
            Rp {{ number_format(($penginapan->harga_per_malam ?? 350000) * 2) }} / (2 malam)
        </div>

        <!-- TOMBOL -->
        <div style="margin-top:20px">
            <button type="submit">Lanjut ke pembayaran</button>
        </div>

        <a href="/users/pengguna/detail/{{ $id_penginapan }}">
            Kembali ke detail penginapan
        </a>

    </form>

</div>

</body>
</html>
