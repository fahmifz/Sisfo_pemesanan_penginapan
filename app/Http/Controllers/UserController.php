<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // =========================
    // DASHBOARD USER
    // =========================
    public function dashboard()
    {
        if (!session()->has('login')) {
            return redirect('/')
                ->with('error', 'Silakan login terlebih dahulu');
        }

        if (session('role') != 'user') {
            return redirect('/')
                ->with('error', 'Akses ditolak!');
        }

        $penginapan = DB::table('penginapan')->get();

        return view('users.index', compact('penginapan'));
    }

    // =========================
    // FORM EDIT PROFIL
    // =========================
    public function editProfil()
    {
        if (!session()->has('login')) {
            return redirect('/')
                ->with('error', 'Silakan login terlebih dahulu');
        }

        $user = DB::table('data_user')
            ->where('id', session('id'))
            ->first();

        return view('admin.editprofil', compact('user'));
    }

    // =========================
    // UPDATE PROFIL
    // =========================
    public function updateProfil(Request $request)
    {
        if (!session()->has('login')) {
            return redirect('/')
                ->with('error', 'Silakan login terlebih dahulu');
        }

        $request->validate([
            'nama_user' => 'required',
            'username'  => 'required',
            'email'     => 'required|email',
        ]);

        $data = [
            'nama_user' => $request->nama_user,
            'username'  => $request->username,
            'email'     => $request->email,
            'updated_at'=> now(),
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        DB::table('data_user')
            ->where('id', session('id'))
            ->update($data);

        session([
            'nama' => $request->nama_user,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
