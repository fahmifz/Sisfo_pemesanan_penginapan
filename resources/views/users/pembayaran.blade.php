<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran</title>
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
        .box {
            border: 2px solid black;
            padding: 10px;
            margin-bottom: 15px;
        }
        .row {
            margin-bottom: 10px;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 6px;
            border: 2px solid black;
        }
        button {
            border: 2px solid black;
            background: white;
            padding: 6px 15px;
            cursor: pointer;
        }
        .radio-group {
            display: flex;
            gap: 20px;
            margin: 10px 0;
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

    <h3>Ringkasan Pemesanan</h3>

    <form action="/user/pembayaran/simpan" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- RINGKASAN -->
        <div class="box">
            <p><b>{{ $penginapan->nama_penginapan }}</b></p>
            <p>Lokasi : {{ $penginapan->alamat }}</p>
            <p>Check-in : {{ $checkin }}</p>
            <p>Total : Rp {{ number_format($jumlah) }}</p>
        </div>

        <b>Metode Pembayaran</b><br>
        <label>
            <input type="radio" name="metode_pembayaran" value="Transfer Bank" required>
            Transfer Bank
        </label><br>
        <label>
            <input type="radio" name="metode_pembayaran" value="Kartu Kredit/Debit">
            Kartu Kredit / Debit
        </label><br>
        <label>
            <input type="radio" name="metode_pembayaran" value="E-Wallet">
            E-Wallet
        </label>

        <p>
            <label>Nama Pemilik Rekening</label><br>
            <input type="text" name="nama_rekening" required>
        </p>

        <p>
            <label>Nomor Rekening</label><br>
            <input type="text" name="nomor_rekening" required>
        </p>

        <p>
            <label>Upload Bukti Transfer</label><br>
            <input type="file" name="bukti_transfer" required>
        </p>

        <!-- DATA LAIN -->
        <input type="hidden" name="penginapan_id" value="{{ $penginapan->id }}">
        <input type="hidden" name="nama_pengguna" value="{{ session('nama') }}">
        <input type="hidden" name="email" value="{{ session('email') }}">
        <input type="hidden" name="jumlah" value="{{ $jumlah }}">

        <button type="submit">Konfirmasi Pembayaran</button>
    </form>


</div>

</body>
</html>
