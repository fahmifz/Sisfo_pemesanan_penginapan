<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembayaran::query();

        // filter bulan
        if ($request->bulan) {
            $query->whereMonth('created_at', $request->bulan);
        }

        // filter tahun
        if ($request->tahun) {
            $query->whereYear('created_at', $request->tahun);
        }

        $laporan = $query->orderBy('created_at', 'desc')->get();

        return view('admin/laporan/laporanTransaksi', compact('laporan'));
    }
}
