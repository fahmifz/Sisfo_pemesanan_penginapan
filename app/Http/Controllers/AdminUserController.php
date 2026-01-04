<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    // =========================
    // LIST SEMUA USER
    // =========================
    public function kelolaPengguna()
    {
        $users = DB::table('data_user')->get();
        return view('admin.pengguna.DataUser', compact('users'));
    }
    
    // =========================
    // FORM TAMBAH USER
    // =========================
    public function create()
    {
        return view('admin.pengguna.tambahDataUser');
    }

    // =========================
    // SIMPAN USER BARU
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'nama_user' => 'required',
            'username'  => 'required|unique:data_user,username',
            'email'     => 'required|email|unique:data_user,email',
            'password'  => 'required|min:6',
            'role'      => 'required'
        ]);

        DB::table('data_user')->insert([
            'nama_user' => $request->nama_user,
            'username'  => $request->username,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);

        return redirect()->route('admin.pengguna.index')->with('success', 'User berhasil ditambahkan');
    }

    // =========================
    // FORM EDIT USER
    // =========================
    public function edit($id)
    {
        $user = DB::table('data_user')->where('id', $id)->first();
        return view('admin.pengguna.editDataUser', compact('user'));
    }

    // =========================
    // UPDATE USER
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_user' => 'required',
            'username'  => "required|unique:data_user,username,$id",
            'email'     => "required|email|unique:data_user,email,$id",
            'role'      => 'required'
        ]);

        $data = [
            'nama_user' => $request->nama_user,
            'username'  => $request->username,
            'email'     => $request->email,
            'role'      => $request->role,
            'updated_at'=> now(),
        ];

        if($request->password){
            $data['password'] = Hash::make($request->password);
        }

        DB::table('data_user')->where('id', $id)->update($data);

        return redirect()->route('admin.pengguna.index')->with('success', 'User berhasil diperbarui');
    }

    // =========================
    // HAPUS USER
    // =========================
    public function destroy($id)
    {
        DB::table('data_user')->where('id', $id)->delete();
        return redirect()->route('admin.pengguna.index')->with('success', 'User berhasil dihapus');
    }
}
