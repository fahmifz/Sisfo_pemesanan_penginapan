<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    // tampilkan form pemesanan
    public function index(Request $request)
    {
        $penginapan = DB::table('penginapan')
            ->where('id', $request->id)
            ->first();

        return view('users.pemesanan.pemesanan', [
            'id_penginapan' => $request->id,
            'penginapan' => $penginapan
        ]);
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'tanggal_checkin' => 'required',
            'tanggal_checkout' => 'required',
        ]);

        $checkin  = strtotime($request->tanggal_checkin);
        $checkout = strtotime($request->tanggal_checkout);
        $jumlah_malam = ($checkout - $checkin) / 86400;

        // 🔥 AMBIL DATA PENGINAPAN
        $penginapan = DB::table('penginapan')
            ->where('id', $request->penginapan_id)
            ->first();

        $harga_per_malam = $penginapan->harga_per_malam;
        $total_harga = $jumlah_malam * $harga_per_malam;

        DB::table('pemesanan')->insert([
            'user_id' => session('id'),
            'penginapan_id' => $request->penginapan_id,
            'tanggal_checkin' => $request->tanggal_checkin,
            'tanggal_checkout' => $request->tanggal_checkout,
            'total_harga' => $total_harga,
            'status' => 'Pending',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->to('/user/pembayaran?penginapan_id=' 
            . $request->penginapan_id 
            . '&jumlah=' . $total_harga
            . '&checkin=' . $request->tanggal_checkin
        );
    }

}
