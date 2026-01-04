<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User - Admin</title>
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

    <div class="flex flex-1 overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-white p-6 shadow-lg">
            <nav class="space-y-2">
                <a href="/Admin/dashboard" class="block px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-700">
                    Dashboard
                </a>
                <a href="/Admin/kelolaPenginapan" class="block px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-700">
                    Kelola Penginapan
                </a>
                <a href="/Admin/kelolaPembayaran" class="block px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-700">
                    Kelola Pembayaran
                </a>
                <a href="/Admin/kelolaPengguna" class="block px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-700">
                    Kelola Pengguna
                </a>
                <a href="/Admin/laporan" class="block px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-700">
                    Laporan Transaksi
                </a>
            </nav>
        </aside>

        <!-- Main content -->
        <main class="flex-1 p-6 overflow-auto">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">Tambah User Baru</h2>

            <!-- Alert sukses / error -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Tambah User -->
            <div class="bg-white shadow-md rounded-lg p-6 max-w-2xl">
                <form action="/Admin/pengguna/store" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 mb-1">Nama User</label>
                        <input type="text" name="nama_user" value="{{ old('nama_user') }}" class="w-full border px-3 py-2 rounded-md" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 mb-1">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" class="w-full border px-3 py-2 rounded-md" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full border px-3 py-2 rounded-md" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" class="w-full border px-3 py-2 rounded-md" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 mb-1">Role</label>
                        <select name="role" class="w-full border px-3 py-2 rounded-md" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ old('role')=='user' ? 'selected' : '' }}>User</option>
                        </select>
                    </div>

                    <div class="flex justify-between">
                        <a href="/Admin/kelolaPengguna" class="px-4 py-2 bg-gray-400 text-white rounded-md hover:bg-gray-500">Kembali</a>
                        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600">Simpan</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>

</body>
</html>
