<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('pembayaran')
            ->join('penginapan', 'pembayaran.penginapan_id', '=', 'penginapan.id')
            ->select(
                'pembayaran.id',
                'pembayaran.nama_pengguna',
                'pembayaran.jumlah as total_bayar',
                'pembayaran.status',
                'pembayaran.created_at',
                'penginapan.nama_penginapan'
            );

        if ($request->bulan) {
            $query->whereMonth('pembayaran.created_at', $request->bulan);
        }

        if ($request->tahun) {
            $query->whereYear('pembayaran.created_at', $request->tahun);
        }

        $laporan = $query->orderBy('pembayaran.created_at', 'desc')->get();

        return view('admin.laporan.laporanTransaksi', compact('laporan'));
    }

}
