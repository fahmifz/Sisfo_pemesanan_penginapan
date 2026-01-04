<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Ulasan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex flex-col h-screen">

    <!-- HEADER -->
    <header class="bg-white shadow-md p-4 flex justify-between items-center z-10">
        <h1 class="text-xl font-bold text-gray-800">
            Sistem Informasi Pemesanan Penginapan
        </h1>

        <div class="flex items-center space-x-4">
            <span class="text-gray-700 font-medium">
                {{ session('nama') }}
            </span>

            <a href="/profil/edit" class="text-blue-600 hover:text-blue-900">
                Edit Profil
            </a>

            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-gray-600 hover:text-gray-900">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <div class="flex flex-1 overflow-hidden">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-gray-800 text-white p-6 shadow-lg">
            <nav class="space-y-2">
                <a href="/Admin/dashboard" class="block px-4 py-2 rounded-md hover:bg-gray-700">
                    Dashboard
                </a>
                <a href="/Admin/kelolaPenginapan" class="block px-4 py-2 rounded-md hover:bg-gray-700">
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

                <!-- MENU ULASAN (AKTIF) -->
                <a href="/admin/ulasan"
                   class="block px-4 py-2 rounded-md bg-gray-700 font-semibold">
                    Ulasan
                </a>
            </nav>
        </aside>

        <!-- KONTEN -->
        <main class="flex-1 p-6 overflow-auto">

            <h2 class="text-3xl font-bold text-gray-800 mb-6">
                Data Ulasan Pengguna
            </h2>

            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr class="">
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">No</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Penginapan</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">User</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Rating</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Komentar</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($ulasan as $u)
                        <tr>
                            <td class="px-6 py-4 text-sm">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 text-sm">{{ $u->nama_penginapan }}</td>
                            <td class="px-6 py-4 text-sm">{{ $u->nama_user }}</td>
                            <td class="px-6 py-4 text-sm text-yellow-500">
                                {{ $u->rating }} ⭐
                            </td>
                            <td class="px-6 py-4 text-sm">{{ $u->komentar }}</td>
                            <td class="px-6 py-4 text-sm">
                                {{ date('d-m-Y', strtotime($u->created_at)) }}
                            </td>
                            <td class="px-6 py-4">
                                <form action="/admin/ulasan/{{ $u->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        onclick="return confirm('Hapus ulasan ini?')"
                                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                Belum ada ulasan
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
