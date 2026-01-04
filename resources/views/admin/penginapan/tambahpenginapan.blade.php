<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Tambah Penginapan</title>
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
                <a href="/Admin/dashboard" class="block px-4 py-2 hover:bg-gray-700 rounded">
                    Dashboard
                </a>
                <a href="/Admin/kelolaPenginapan" class="block px-4 py-2 bg-gray-700 rounded">
                    Kelola Penginapan
                </a>
                <a href="/Admin/kelolaPembayaran" class="block px-4 py-2 hover:bg-gray-700 rounded">
                    Kelola Pembayaran
                </a>
                <a href="/Admin/kelolaPengguna" class="block px-4 py-2 hover:bg-gray-700 rounded">
                    Kelola Pengguna
                </a>
                <a href="/Admin/laporan" class="block px-4 py-2 hover:bg-gray-700 rounded">
                    Laporan Transaksi
                </a>
            </nav>
        </aside>

        <!-- CONTENT -->
        <main class="flex-1 p-6 overflow-auto">

            <div class="max-w-2xl bg-white p-6 rounded-lg shadow">

                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    Tambah Data Penginapan
                </h2>

                <!-- FORM -->
                <form action="/Admin/penginapan/simpan" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!-- Nama -->
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">
                            Nama Penginapan
                        </label>
                        <input type="text"
                               name="nama_penginapan"
                               class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400"
                               placeholder="Masukkan nama penginapan">
                    </div>

                    <!-- Alamat -->
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">
                            Alamat
                        </label>
                        <textarea name="alamat"
                                  rows="3"
                                  class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400"
                                  placeholder="Masukkan alamat penginapan"></textarea>
                    </div>
                    <!-- jenis -->
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">
                            Jenis
                        </label>
                        <textarea name="jenis"
                                  {{-- rows="4" --}}
                                  class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400"
                                  placeholder="Masukkan alamat jenis"></textarea>
                    </div>

                    <!-- Harga -->
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">
                            Harga per Malam
                        </label>
                        <input type="number"
                               name="harga_per_malam"
                               class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400"
                               placeholder="Contoh: 350000">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">
                            Fasilitas
                        </label>
                        <textarea name="fasilitas"
                            rows="4"
                            class="w-full border rounded px-3 py-2"
                            placeholder="Contoh: WiFi, AC, TV, Parkir, Kamar mandi dalam"></textarea>
                    </div>


                    <!-- Jumlah Kamar -->
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2">
                            Jumlah Kamar
                        </label>
                        <input type="number"
                               name="jumlah_kamar"
                               class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400"
                               placeholder="Contoh: 10">
                    </div>

                    <!-- FOTO -->
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2">
                            Foto Penginapan
                        </label>
                        <input type="file"
                            name="foto"
                            class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>


                    <!-- BUTTON -->
                    <div class="flex justify-between">
                        <a href="/Admin/kelolaPenginapan"
                           class="text-gray-600 hover:underline">
                            ← Kembali
                        </a>

                        <button type="submit"
                                class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>

        </main>
    </div>
</div>

</body>
</html>
