<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    // READ - tampilkan semua pembayaran
    public function pembayaran()
    {
        $pembayaran = Pembayaran::all();
        return view('admin.pembayaran.dataPembayaran', compact('pembayaran'));
    }
    
    // CREATE - simpan pembayaran baru
    public function store(Request $request)
    {
        $request->validate([
            'penginapan' => 'required',
            'nama_pengguna' => 'required',
            'email' => 'required|email',
            'jumlah' => 'required|numeric'
        ]);

        Pembayaran::create([
            'penginapan' => $request->penginapan,
            'nama_pengguna' => $request->nama_pengguna,
            'email' => $request->email,
            'jumlah' => $request->jumlah,
            'status' => 'pending'
        ]);

        // redirect ke halaman pembayaran agar $pembayaran tersedia
        return redirect()->route('pembayaran')->with('success','Pembayaran berhasil ditambahkan');
    }

    // UPDATE - verifikasi pembayaran
    public function verify($id)
{
    // ambil pembayaran
    $pembayaran = Pembayaran::findOrFail($id);

    // 1. update pembayaran
    $pembayaran->update([
        'status' => 'verified'
    ]);

    // 2. update pemesanan (INI YANG KAMU KURANG)
    DB::table('pemesanan')
        ->where('user_id', $pembayaran->user_id)
        ->where('penginapan_id', $pembayaran->penginapan_id)
        ->update([
            'status' => 'Terverifikasi',
            'updated_at' => now()
        ]);

    return redirect()->route('pembayaran')
        ->with('success', 'Pembayaran & pemesanan berhasil diverifikasi');
}

    // DELETE - hapus pembayaran
    public function destroy($id)
    {
        Pembayaran::findOrFail($id)->delete();
        return redirect()->route('pembayaran')->with('success','Data berhasil dihapus');
    }
}
