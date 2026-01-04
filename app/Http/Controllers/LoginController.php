<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;   // ✅ WAJIB
use Illuminate\Support\Facades\Hash; // ✅ WAJIB

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // ✅ PAKAI TABEL YANG BENAR: data_user
        $user = DB::table('data_user')
            ->where('username', $request->username)
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {

            session([
                'login' => true,
                'id'    => $user->id,
                'nama'  => $user->nama_user, // ✅ SESUAI MIGRATION
                'email' => $user->email,
                'role'  => $user->role,
            ]);

            // ✅ ARAHKAN SESUAI ROLE
            if ($user->role == 'admin') {
                return redirect('/Admin/dashboard');
            } else {
                return redirect('/dashboard-user');
            }
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }
}
