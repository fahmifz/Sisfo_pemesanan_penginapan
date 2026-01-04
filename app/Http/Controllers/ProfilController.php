<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    // =========================
    // TAMPILKAN FORM EDIT PROFIL
    // =========================
    public function edit()
    {
        $user = DB::table('data_user')
            ->where('id', session('id'))
            ->first();

        if (session('role') == 'admin') {
            return view('admin.editprofil', compact('user'));
        } else {
            return view('users.editprofil', compact('user'));
        }
    }

    // =========================
    // SIMPAN PERUBAHAN PROFIL
    // =========================
    public function update(Request $request)
    {
        $data = [
            'nama_user' => $request->nama_user,
            'username'  => $request->username,
            'email'     => $request->email,
        ];

        if ($request->password != '') {
            $data['password'] = Hash::make($request->password);
        }

        DB::table('data_user')->where('id', session('id'))->update($data);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}