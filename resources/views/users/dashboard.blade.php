<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pengguna</title>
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
        }
        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .search-box {
            display: flex;
            gap: 5px;
            margin-bottom: 20px;
        }
        input[type="text"] {
            flex: 1;
            padding: 6px;
            border: 2px solid black;
        }
        button {
            padding: 6px 15px;
            border: 2px solid black;
            background: white;
            cursor: pointer;
        }
        .section {
            margin-top: 20px;
        }
        .penginapan {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
        }
        .status-box {
            margin-top: 10px;
            padding: 6px;
            border: 2px solid black;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- JUDUL + LOGOUT -->
    <div class="top">
        <h3>Sistem Informasi Pemesanan Penginapan</h3>

        <form action="/logout" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <!-- CARI -->
    <div class="search-box">
        <form action="/dashboard-user" method="GET">
            <input type="text" name="cari" placeholder="Cari Pegawai .." value="{{ old('cari') }}">
            <input type="submit" value="CARI">
        </form>
    </div>

    <!-- DAFTAR PENGINAPAN -->
    <div class="section">
        <b>Daftar Penginapan</b>

        @foreach ($penginapan as $p)
        <div class="penginapan">
            <span>{{ $p->nama_penginapan }}</span>
            <a href="/Users/pengguna/detail/{{ $p->id }}">
                <button>Lihat detail</button>
            </a>
        </div>
        @endforeach
    </div>

    <!-- STATUS PEMESANAN -->
    <div class="section">
        <b>Status Pemesanan</b>
        <div class="status-box">
            @if($pesanan)
                <p><b>Penginapan:</b> {{ $pesanan->nama_penginapan }}</p>
                <p><b>Check-in:</b> {{ $pesanan->tanggal_checkin }}</p>
                <p><b>Total:</b> Rp {{ number_format($pesanan->total_harga) }}</p>
                <p><b>Status:</b> {{ $pesanan->status }}</p>

                @if($pesanan->status == 'terverifikasi')
                    <hr>
                    <a href="/ulasan/{{ $pesanan->id }}">
                        <button>Beri Ulasan</button>
                    </a>
                @endif

            @else
                Belum ada pesanan
            @endif
        </div>
    </div>

</div>

</body>
</html>
