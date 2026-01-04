<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Laporan Transaksi</title>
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

    <div class="flex flex-1 overflow-hidden">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-gray-800 text-white p-6 shadow-lg">
            <nav class="space-y-2">
                <a href="/Admin/dashboard" class="block px-4 py-2 rounded-md hover:bg-gray-700">Dashboard</a>
                <a href="/Admin/kelolaPenginapan" class="block px-4 py-2 rounded-md hover:bg-gray-700">Kelola Penginapan</a>
                <a href="/Admin/kelolaPembayaran" class="block px-4 py-2 rounded-md hover:bg-gray-700">Kelola Pembayaran</a>
                <a href="/Admin/kelolaPengguna" class="block px-4 py-2 rounded-md hover:bg-gray-700">Kelola Pengguna</a>
                <a href="/Admin/laporan" class="block px-4 py-2 rounded-md bg-gray-700">Laporan Transaksi</a>
            </nav>
        </aside>

        <!-- MAIN -->
        <main class="flex-1 p-6 overflow-auto">

            <h2 class="text-3xl font-bold text-gray-800 mb-6">Laporan Transaksi</h2>

            <!-- FILTER -->
            <form action="/Admin/laporan" method="GET"
                  class="bg-white p-4 rounded-lg shadow-md mb-6 flex items-end space-x-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700">Bulan</label>
                    <select name="bulan" class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">Semua</option>
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6">Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Tahun</label>
                    <select name="tahun" class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">Semua</option>
                        <option value="2025">2025</option>
                        <option value="2024">2024</option>
                        <option value="2023">2023</option>
                    </select>
                </div>

                <button type="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">
                    Tampilkan
                </button>
            </form>

            <!-- TABLE -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID Transaksi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Pengguna</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penginapan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Pembayaran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal & Status</th>
                    </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                    @forelse($laporan as $row)
                        <tr>
                            <td class="px-6 py-4 text-sm">
                                TR{{ str_pad($row->id, 3, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-6 py-4 text-sm">{{ $row->nama_pengguna }}</td>
                            <td class="px-6 py-4 text-sm">{{ $row->nama_penginapan }}</td>

                            <td class="px-6 py-4 text-sm">
                                Rp {{ number_format($row->total_bayar, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                {{ \Carbon\Carbon::parse($row->created_at)->format('d M Y') }} - {{ ucfirst($row->status) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                Data tidak ditemukan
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
