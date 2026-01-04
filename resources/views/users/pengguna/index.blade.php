<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Penginapan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-blue-700 text-white p-6">
        <h2 class="text-xl font-bold mb-6">Menu Pengguna</h2>
        <ul class="space-y-3">
            <li><a href="/dashboard">Dashboard</a></li>
            <li><a href="/users/pengguna/index">Detail Penginapan</a></li>
            <li><a href="/pemesanan">Pemesanan</a></li>
            <li><a href="/pembayaran">Pembayaran</a></li>
            <li><a href="/status-pemesanan">Status Pemesanan</a></li>
            <li><a href="/pemesanan/batal">Batalkan Pemesanan</a></li>
            <li><a href="/ulasan">Ulasan</a></li>
        </ul>
    </aside>

    <!-- KONTEN -->
    <main class="flex-1 p-6">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Daftar Penginapan</h1>

            <form action="/logout" method="POST">
                @csrf
                <button class="bg-red-500 text-white px-4 py-1 rounded">
                    Logout
                </button>
            </form>
        </div>

        <!-- ISI HALAMAN -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            @foreach ($penginapan as $p)
            <div class="bg-white rounded shadow p-4 flex gap-4">
                <img src="{{ asset('foto_penginapan/'.$p->foto) }}"
                     class="w-40 h-28 object-cover rounded">

                <div>
                    <h3 class="font-bold text-lg">{{ $p->nama_penginapan }}</h3>
                    <p>{{ $p->alamat }}</p>
                    <p class="font-semibold">
                        Rp {{ number_format($p->harga_per_malam) }} / malam
                    </p>

                    <a href="/users/pengguna/detail/{{ $p->id }}"
                       class="inline-block mt-2 bg-blue-500 text-white px-4 py-1 rounded">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach

        </div>

    </main>

</div>
</body>
</html>
