<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Pembayaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex flex-col h-screen">
    
    <!-- Header -->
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

    <!-- Konten -->
    <div class="flex flex-1 overflow-hidden">
        
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-white p-6 shadow-lg">
            <nav class="space-y-2">
                <a href="/Admin/dashboard" class="block px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-700">Dashboard</a>
                <a href="/Admin/kelolaPenginapan" class="block px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-700">Kelola Penginapan</a>
                <a href="/Admin/kelolaPembayaran" class="block px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-700">Kelola Pembayaran</a>
                <a href="/Admin/kelolaPengguna" class="block px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-700">Kelola Pengguna</a>
                <a href="/Admin/laporan" class="block px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-700">Laporan Transaksi</a>
            </nav>
        </aside>

        <!-- Main -->
        <main class="flex-1 p-6 overflow-auto">

            <h2 class="text-3xl font-bold text-gray-800 mb-6">Kelola Pembayaran</h2>

            {{-- Alert sukses --}}
            @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
            @endif

            <!-- Tabel Pembayaran -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            {{-- <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Penginapan</th> --}}
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pengguna</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($pembayaran as $p)
                        <tr>
                            {{-- <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $p->penginapan }}
                            </td> --}}
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $p->nama_pengguna }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $p->email }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                Rp {{ number_format($p->jumlah) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex gap-2">
                                
                                @if($p->status == 'pending')
                                <form action="{{ route('pembayaran.verify',$p->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button class="bg-yellow-500 text-white px-4 py-1 rounded-md shadow hover:bg-yellow-600">
                                        Verifikasi
                                    </button>
                                </form>
                                @else
                                <span class="bg-green-500 text-white px-4 py-1 rounded-md">Verified</span>
                                @endif

                                <form action="{{ route('pembayaran.destroy',$p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-500 text-white px-4 py-1 rounded-md shadow hover:bg-red-600">
                                        Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </main>
    </div>
</div>

</body>
</html>
