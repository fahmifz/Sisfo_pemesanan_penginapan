<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function index(Request $request)
{
    // ambil pemesanan terakhir user
    $pemesanan = DB::table('pemesanan')
        ->where('user_id', session('id'))
        ->latest()
        ->first();

    if (!$pemesanan) {
        abort(404);
    }

    $penginapan = DB::table('penginapan')
        ->where('id', $pemesanan->penginapan_id)
        ->first();

    return view('users.pembayaran', [
        'penginapan' => $penginapan,
        'jumlah'     => $pemesanan->total_harga,
        'checkin'    => $pemesanan->tanggal_checkin
    ]);
}


    public function simpan(Request $request)
{
    $request->validate([
        'penginapan_id'     => 'required',
        'metode_pembayaran' => 'required',
        'nama_rekening'     => 'required',
        'nomor_rekening'    => 'required',
        'jumlah'            => 'required|numeric',
        'bukti_transfer'    => 'required|image'
    ]);

    $bukti = $request->file('bukti_transfer')
        ->store('bukti_transfer', 'public');

    DB::table('pembayaran')->insert([
        'user_id'           => session('id'),
        'penginapan_id'     => $request->penginapan_id,
        'nama_pengguna'     => session('nama'),
        'email'             => session('email'),
        'metode_pembayaran' => $request->metode_pembayaran,
        'nama_rekening'     => $request->nama_rekening,
        'nomor_rekening'    => $request->nomor_rekening,
        'bukti_transfer'    => $bukti,
        'jumlah'            => $request->jumlah,
        'status'            => 'pending',
        'created_at'        => now(),
        'updated_at'        => now(),
    ]);

    return redirect('/dashboard-user')
        ->with('success', 'Pembayaran berhasil dikirim');
}

}
