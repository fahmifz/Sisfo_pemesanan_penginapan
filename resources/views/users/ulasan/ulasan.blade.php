<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ulasan Penginapan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: white;
        }

        .container {
            width: 400px;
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

        .rating {
            font-size: 20px;
            margin: 10px 0;
        }

        textarea {
            width: 100%;
            height: 80px;
            border: 2px solid black;
            padding: 5px;
        }

        input[type="file"] {
            margin-top: 5px;
        }

        button {
            margin-top: 15px;
            padding: 6px 15px;
            border: 2px solid black;
            background: white;
            cursor: pointer;
        }

        .back {
            margin-top: 10px;
            display: block;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">

    <h3>Ulasan Penginapan</h3>

    <!-- INFO PENGINAPAN -->
    <div class="box">
        <p><b>Nama:</b> {{ $pesanan->nama_penginapan }}</p>
        <p><b>Alamat:</b> {{ $pesanan->alamat ?? '-' }}</p>
        <p><b>Check-in:</b> {{ $pesanan->tanggal_checkin }}</p>
        <p><b>Total:</b> Rp {{ number_format($pesanan->total_harga) }}</p>
    </div>

    <!-- FORM ULASAN -->
    <form action="/ulasan/simpan" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="penginapan_id" value="{{ $pesanan->penginapan_id }}">

        <p><b>Beri Penilaian:</b></p>
        <div class="rating">
            <label><input type="radio" name="rating" value="1"> ★</label><br>
            <label><input type="radio" name="rating" value="2"> ★★</label><br>
            <label><input type="radio" name="rating" value="3"> ★★★</label><br>
            <label><input type="radio" name="rating" value="4"> ★★★★</label><br>
            <label><input type="radio" name="rating" value="5"> ★★★★★</label>
        </div>

        <p><b>Tulis Ulasan Anda</b></p>
        <textarea name="ulasan" required></textarea>

        <p><b>Upload Foto (opsional):</b></p>
        <input type="file" name="foto">

        <br>
        <button type="submit">Kirim Ulasan</button>
    </form>

    <a href="/dashboard-user" class="back">Kembali ke Dashboard</a>

</div>

</body>
</html>
