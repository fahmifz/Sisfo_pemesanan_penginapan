<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(request $request)
    {
        
        $cari = $request->cari;
        $penginapan = DB::table('penginapan')->get();

   
        $penginapan = DB::table('penginapan')
            ->when($cari, function ($query) use ($cari) {
                   $query->where('nama_penginapan', 'like', "%$cari%");})
            ->get();

        // ambil pesanan user yang login
        $pesanan = DB::table('pemesanan')
            ->join('penginapan', 'pemesanan.penginapan_id', '=', 'penginapan.id')
            ->where('pemesanan.user_id', session('id'))
            ->select(
                'pemesanan.id',
                'penginapan.nama_penginapan',
                'pemesanan.tanggal_checkin',
                'pemesanan.total_harga',
                'pemesanan.status'
        )
        ->orderBy('pemesanan.created_at', 'desc')
        ->first();


        return view('users.dashboard', compact('penginapan', 'pesanan','cari'));
    }
}
