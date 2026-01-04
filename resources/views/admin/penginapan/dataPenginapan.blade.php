<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Data Penginapan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex flex-col h-screen">

    <!-- HEADER -->
    <header class="bg-white shadow-md p-4 flex justify-between items-center z-10">
        <h1 class="text-xl font-bold text-gray-800">
            Sistem Informasi Pemesanan Penginapan
        </h1>

        <!-- KANAN ATAS: NAMA + EDIT PROFIL + LOGOUT -->
        <div class="flex items-center space-x-4">
            <span class="text-gray-700 font-medium">
                {{ session('nama') }}
            </span>

            <a href="/profil/edit" class="mr-4 text-blue-600 hover:text-blue-900">
                Edit Profil
            </a>

            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-gray-600 hover:text-gray-900 focus:outline-none">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <div class="flex flex-1">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-gray-800 text-white p-6">
            <nav class="space-y-2">
                <a href="/Admin/dashboard" class="block px-4 py-2 rounded-md hover:bg-gray-700">
                    Dashboard
                </a>
                <a href="/Admin/kelolaPenginapan" class="block px-4 py-2 rounded-md bg-gray-700">
                    Kelola Penginapan
                </a>
                <a href="/Admin/kelolaPembayaran" class="block px-4 py-2 rounded-md hover:bg-gray-700">
                    Kelola Pembayaran
                </a>
                <a href="/Admin/kelolaPengguna" class="block px-4 py-2 rounded-md hover:bg-gray-700">
                    Kelola Pengguna
                </a>
                <a href="/Admin/laporan" class="block px-4 py-2 rounded-md hover:bg-gray-700">
                    Laporan Transaksi
                </a>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-6 overflow-auto">

            <!-- JUDUL -->
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-3xl font-bold text-gray-800">
                    Kelola Data Penginapan
                </h2>
            </div>

            <!-- TOMBOL TAMBAH -->
            <div class="mb-4">
                <a href="/Admin/tambahPenginapan"
                   class="bg-green-500 text-white px-4 py-2 rounded-md shadow hover:bg-green-600 transition">
                    + Tambah Penginapan
                </a>
            </div>

            <!-- TABEL -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">

                    <!-- HEADER TABEL -->
                    <thead class="bg-gray-50 ">
                        <tr class="text-center">
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Foto
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Nama
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Alamat
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Harga / Malam
                            </th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">
                                Fasilitas
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <!-- BODY -->
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($penginapan as $p)
                        <tr class="text-center">
                                <td class="px-6 py-4">
                                    @if($p->foto)
                                        <img src="{{ asset('foto_penginapan/'.$p->foto) }}"
                                            class="w-24 h-16 object-cover rounded shadow">
                                    @else
                                        <div class="w-24 h-16 bg-gray-200 flex items-center justify-center text-gray-500 rounded">
                                            Tidak ada foto
                                        </div>
                                    @endif
                                </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ $p->nama_penginapan }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $p->alamat }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-600">
                                Rp {{ number_format($p->harga_per_malam) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $p->fasilitas ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm font-medium">
                                <a href="/Admin/edit/{{ $p->id }}"
                                   class="bg-blue-500 text-white px-3 py-1 rounded shadow hover:bg-blue-600">
                                    Edit
                                </a>

                                <form action="/Admin/hapus/{{ $p->id }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Yakin hapus data ini?')"
                                        class="bg-red-500 text-white px-3 py-1 rounded shadow hover:bg-red-600 ml-1">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-gray-500">
                                Data penginapan belum tersedia
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </main>
    </div>
</div>

</body>
</html>
