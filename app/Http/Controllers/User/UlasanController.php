<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UlasanController extends Controller
{
    public function index()
    {
        $pesanan = DB::table('pemesanan')
            ->join('penginapan', 'pemesanan.penginapan_id', '=', 'penginapan.id')
            ->where('pemesanan.user_id', session('id'))
            ->select(
                'pemesanan.id as pemesanan_id',
                'penginapan.id as penginapan_id',
                'penginapan.nama_penginapan',
                'pemesanan.tanggal_checkin',
                'pemesanan.total_harga',
                'pemesanan.status'
        )
        ->orderBy('pemesanan.created_at', 'desc')
        ->first();

        return view('users.ulasan.ulasan', compact('pesanan'));
    }

    public function simpan(Request $request)
    {
        DB::table('ulasan')->insert([
            'user_id' => session('id'),
            'penginapan_id' => $request->penginapan_id,
            'rating' => $request->rating,
            'komentar' => $request->ulasan
        ]);

        return redirect('/dashboard-user');
    }
}
