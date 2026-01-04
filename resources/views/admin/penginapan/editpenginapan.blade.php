<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Penginapan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex flex-col h-screen">

    <!-- HEADER -->
    <header class="bg-white shadow-md p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-gray-800">
            Sistem Informasi Pemesanan Penginapan
        </h1>
        <span class="text-gray-600">Admin</span>
    </header><header class="bg-white shadow-md p-4 flex justify-between items-center z-10">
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

        <!-- MAIN -->
        <main class="flex-1 p-6 overflow-auto">

            <h2 class="text-3xl font-bold text-gray-800 mb-6">
                Edit Penginapan
            </h2>

            <div class="bg-white shadow-md rounded-lg p-6 max-w-xl">

                <form action="/Admin/penginapan/update/{{ $penginapan->id }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- NAMA -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Nama Penginapan
                        </label>
                        <input type="text" name="nama_penginapan"
                               value="{{ $penginapan->nama_penginapan }}"
                               class="mt-1 block w-full border rounded px-3 py-2">
                    </div>

                    <!-- ALAMAT -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Alamat
                        </label>
                        <textarea name="alamat"
                                  class="mt-1 block w-full border rounded px-3 py-2"
                                  rows="3">{{ $penginapan->alamat }}</textarea>
                    </div>

                    <!-- JENIS -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Jenis Penginapan
                        </label>
                        <select name="jenis" class="mt-1 block w-full border rounded px-3 py-2">
                            <option value="Hotel" {{ $penginapan->jenis == 'Hotel' ? 'selected' : '' }}>Hotel</option>
                            <option value="Villa" {{ $penginapan->jenis == 'Villa' ? 'selected' : '' }}>Villa</option>
                            <option value="Guest House" {{ $penginapan->jenis == 'Guest House' ? 'selected' : '' }}>Guest House</option>
                            <option value="Homestay" {{ $penginapan->jenis == 'Homestay' ? 'selected' : '' }}>Homestay</option>
                        </select>
                    </div>

                    <!-- HARGA -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Harga per Malam
                        </label>
                        <input type="number" name="harga_per_malam"
                               value="{{ $penginapan->harga_per_malam }}"
                               class="mt-1 block w-full border rounded px-3 py-2">
                    </div>

                    <!-- FASILITAS -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Fasilitas
                        </label>

                        <textarea name="fasilitas"
                            rows="4"
                            class="mt-1 block w-full border rounded px-3 py-2"
                            placeholder="Contoh: WiFi, AC, TV, Parkir">{{ old('fasilitas', $penginapan->fasilitas) }}</textarea>
                    </div>

                    <!-- JUMLAH KAMAR -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700">
                            Jumlah Kamar
                        </label>
                        <input type="number" name="jumlah_kamar"
                               value="{{ $penginapan->jumlah_kamar }}"
                               class="mt-1 block w-full border rounded px-3 py-2">
                    </div>

                    <!-- FOTO -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700">
                            Foto Penginapan
                        </label>

                        @if($penginapan->foto)
                            <img src="{{ asset('foto_penginapan/'.$penginapan->foto) }}"
                                class="w-32 h-20 object-cover rounded mb-2">
                        @endif

                        <input type="file" name="foto"
                            class="mt-1 block w-full border rounded px-3 py-2">
                    </div>


                    <!-- BUTTON -->
                    <div class="flex gap-2">
                        <button type="submit"
                                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            Update
                        </button>

                        <a href="/Admin/kelolaPenginapan"
                           class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
                            Batal
                        </a>
                    </div>

                </form>
            </div>

        </main>
    </div>
</div>

</body>
</html>
