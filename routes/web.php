<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MenuController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProfilController;
// use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PenginapanController; // ADMIN
use App\Http\Controllers\UlasanController as ControllersUlasanController;
// USER controllers
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\PenginapanController as UserPenginapanController;
use App\Http\Controllers\User\PembayaranController as UserPembayaranController;
use App\Http\Controllers\User\PemesananController;
use App\Http\Controllers\User\UlasanController as UserUlasanController;


Route::get('/', [MenuController::class, 'index']);
Route::get('/register', [RegisterController::class, 'index']);
Route::post('/register', [RegisterController::class, 'store']);

Route::post('/logout', [MenuController::class, 'loginout']);

Route::post('/login', [LoginController::class, 'login']);
Route::get('/profil/edit', [ProfilController::class, 'edit']);
Route::post('/profil/update', [ProfilController::class, 'update']);

Route::middleware(['ceklogin'])->group(function () {
    // Route::get('/edit-profil', [UserController::class, 'editProfil']);
    // Route::post('/edit-profil', [UserController::class, 'updateProfil']);
    // Route::get('/Users/dashboard', [UserController::class, 'dashboard']);
});

Route::middleware(['ceklogin', 'cekrole:admin'])->group(function () {
    // admin routes
    Route::get('/Admin/dashboard', [MenuController::class, 'adminDashboard']);
    Route::get('/Admin/kelolaPenginapan', [MenuController::class, 'kelolaPenginapan']);
    Route::get('/Admin/kelolaPembayaran', [MenuController::class, 'kelolaPembayaran']);
    // Route::get('/Admin/kelolaPengguna', [MenuController::class, 'kelolaPengguna']);
    Route::get('/Admin/laporan', [MenuController::class, 'laporan']);

    // penginapan routes
    Route::get('/Admin/tambahPenginapan', [PenginapanController::class, 'tambah']);
    Route::post('/Admin/penginapan/simpan', [PenginapanController::class, 'store']);
    Route::get('/Admin/edit/{id}', [PenginapanController::class, 'edit']);
    Route::post('/Admin/penginapan/update/{id}', [PenginapanController::class, 'update']);
    Route::delete('/Admin/hapus/{id}', [PenginapanController::class, 'destroy']);
    
    // pembayaran routes
    Route::get('/Admin/kelolaPembayaran', 
        [\App\Http\Controllers\PembayaranController::class, 'pembayaran']
    )->name('pembayaran');

    Route::post('/Admin/kelolaPembayaran', 
        [\App\Http\Controllers\PembayaranController::class, 'store']
    );

    Route::put('/Admin/kelolaPembayaran/{id}', 
        [\App\Http\Controllers\PembayaranController::class, 'verify']
    )->name('pembayaran.verify');

    Route::delete('/Admin/kelolaPembayaran/{id}', 
        [\App\Http\Controllers\PembayaranController::class, 'destroy']
    )->name('pembayaran.destroy');

    // pengguna routes
    Route::get('/Admin/kelolaPengguna', [AdminUserController::class, 'kelolaPengguna'])->name('admin.pengguna.index');
    Route::get('/Admin/pengguna/create', [AdminUserController::class, 'create'])->name('admin.pengguna.create');
    Route::post('/Admin/pengguna/store', [AdminUserController::class, 'store'])->name('admin.pengguna.store');
    Route::get('/Admin/pengguna/editDataUser/{id}', [AdminUserController::class, 'edit'])->name('admin.pengguna.edit');
    Route::put('/Admin/pengguna/update/{id}', [AdminUserController::class, 'update'])->name('admin.pengguna.update');
    Route::delete('/Admin/pengguna/delete/{id}', [AdminUserController::class, 'destroy'])->name('admin.pengguna.destroy');

    // laporan routes
    Route::get('/Admin/laporan', [LaporanController::class, 'index']);

    Route::get('/admin/ulasan', [ControllersUlasanController::class, 'index']);
    Route::delete('/admin/ulasan/{id}', [ControllersUlasanController::class, 'hapus']);
});

Route::middleware(['ceklogin', 'cekrole:user'])->group(function () {
    Route::get('/dashboard-user', [DashboardController::class, 'index']);
    Route::get('/users/pengguna/index', [UserPenginapanController::class, 'index']);
    Route::get('/Users/pengguna/detail/{id}', [UserPenginapanController::class, 'detail']);

    Route::get('/pemesanan', [PemesananController::class, 'index']);
    Route::post('/pemesanan/simpan', [PemesananController::class, 'simpan']);
    Route::get('/status-pemesanan', [PemesananController::class, 'status']);
    Route::get('/pemesanan/batal/{id}', [PemesananController::class, 'batal']);

    Route::get('/user/pembayaran', [UserPembayaranController::class, 'index']);
    Route::post('/user/pembayaran/simpan', [UserPembayaranController::class, 'simpan']);

    Route::get('/user/Ulasan', [UserUlasanController::class, 'index']);
    Route::post('/user/ulasan/simpan', [UserUlasanController::class, 'simpan']);

    // Route::get('/Users/dashboard', [MenuController::class, 'dashboardUser']);
    // Route::get('/penginapan', [PenginapanController::class, 'index']);
    // Route::get('/penginapan/{id}', [PenginapanController::class, 'detail']);
    // Route::get('/Users/detail', [MenuController::class, 'detail']);
    // Route::get('/Users/pemesanan', [MenuController::class, 'pesanan']);
    // Route::post('/Users/pemesanan', [MenuController::class, 'kirimPesanan']);
    // Route::get('/Users/detailPesanan', [MenuController::class, 'detailPesanan']);
    // Route::get('/Users/Pembayaran', [MenuController::class, 'pembayaran']);
    // Route::post('/Users/Pembayaran', [MenuController::class, 'kirimPembayaran']);
    // Route::get('/Users/ulasan', [MenuController::class, 'ulasan']);
    // Route::get('/Users/status', [MenuController::class, 'status']);
    // Route::get('/Users/cancel', [MenuController::class, 'cancel']);
});