<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    // =========================
    // LOGIN & LOGOUT
    // =========================
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $role = $request->role;

        if ($role == 'Admin') {
            session([
                'login' => true,
                'role'  => 'admin'
            ]);
            return redirect('/Admin/dashboard');
        }

        if ($role == 'User') {
            session([
                'login' => true,
                'role'  => 'user'
            ]);
            return redirect('/Users/dashboard');
        }

        return back()->with('error', 'Role tidak valid');
    }


    public function loginout()
    {
        session()->flush();
        return redirect('/')->with('success','Berhasil logout');
    }

    // =========================
    // ADMIN ROLE
    // =========================
    public function adminDashboard()
    {
        $totalPengguna = DB::table('data_user')->count();
        $totalPenginapan = DB::table('penginapan')->count();
        $transaksiSelesai = DB::table('pembayaran')
            ->where('status', 'verified')
            ->count();

        $transaksiTerbaru = DB::table('pembayaran')
            ->join('penginapan', 'pembayaran.penginapan_id', '=', 'penginapan.id')
            ->select(
                'pembayaran.id',
                'pembayaran.nama_pengguna',
                'penginapan.nama_penginapan',
                'pembayaran.jumlah',
                'pembayaran.status'
            )
            ->orderBy('pembayaran.created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.index', compact(
            'totalPengguna',
            'totalPenginapan',
            'transaksiSelesai',
            'transaksiTerbaru'
        ));
    }


    public function kelolaPenginapan()
    {
        $penginapan = DB::table('penginapan')->get();
        return view('admin/penginapan/dataPenginapan', compact('penginapan'));
    }
    

    public function kelolaPembayaran()
    {
        return view('admin/pembayaran/dataPembayaran');
    }

    // public function kelolaPengguna()
    // {
    //     return view('admin/pengguna/dataUser');
    // }

    public function laporan()
    {
        return view('admin/laporan/laporanTransaksi');
    }

    // =========================
    // USER ROLE
    // =========================
    // public function dashboardUser()
    // {
    //     return view('users/index');
    // }

    // public function detail()
    // {
    //     return view('users/detail');
    // }

    public function ulasan()
    {
        return view('users/ulasan');
    }

    // public function pesanan()
    // {
    //     return view('users/pemesanan');
    // }

    public function kirimPesanan()
    {
        return view('users/pembayaran');
    }

    public function detailPesanan()
    {
        return view('users/detailPesanan');
    }

    public function kirimPembayaran()
    {
        return view('users/payment');
    }

    public function status()
    {
        return view('users/status');
    }

    public function cancel()
    {
        return view('users/cancel');
    }
}
