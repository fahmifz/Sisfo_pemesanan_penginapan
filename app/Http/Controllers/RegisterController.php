<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // =========================
    // FORM REGISTER
    // =========================
    public function index()
    {
        return view('register');
    }

    // =========================
    // PROSES SIMPAN USER
    // =========================
    public function store(Request $request)
    {
        // Validasi dasar
        $request->validate([
            'nama_lengkap' => 'required',
            'username'     => 'required',
            'email'        => 'required|email',
            'password'     => 'required|min:5',
        ]);

        // Cek username sudah ada atau belum
        $cekUser = DB::table('data_user')
            ->where('username', $request->username)
            ->first();

        if ($cekUser) {
            return back()->withInput()->with('error', 'Username telah terdaftar!');
        }

        // Cek email sudah ada atau belum
        $cekEmail = DB::table('data_user')
            ->where('email', $request->email)
            ->first();

        if ($cekEmail) {
            return back()->withInput()->with('error', 'Email telah terdaftar!');
        }

        // Simpan data user baru
        $simpan = DB::table('data_user')->insert([
            'nama_user'  => $request->nama_lengkap,
            'username'   => $request->username,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => 'user',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($simpan) {
            return redirect('/')->with('success', 'Akun berhasil dibuat! Silakan login.');
        } else {
            return back()->with('error', 'Akun gagal dibuat!');
        }
    }
}
