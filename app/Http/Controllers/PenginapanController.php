<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenginapanController extends Controller
{
    // =========================
    // TAMPIL DATA (USER & ADMIN)
    // =========================
    public function index(Request $request)
    {
        $query = DB::table('penginapan');

        if ($request->cari) {
            $query->where('nama_penginapan', 'like', '%' . $request->cari . '%');
        }

        $penginapan = $query->get();

        // beda view untuk admin & user (AMAN)
        if (session('role') == 'admin') {
            return view('admin.penginapan.index', compact('penginapan'));
        }

        return view('users.index', compact('penginapan'));
    }

    // =========================
    // FORM TAMBAH (ADMIN)
    // =========================
    public function tambah()
    {
        return view('admin/penginapan/tambahpenginapan');
    }

    // =========================
    // SIMPAN DATA (ADMIN)
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'nama_penginapan' => 'required',
            'alamat' => 'required',
            'jenis' => 'required',
            'harga_per_malam' => 'required|numeric',
            'jumlah_kamar' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaFoto = null;

        if ($request->hasFile('foto')) {
            $namaFoto = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('foto_penginapan'), $namaFoto);
        }

        DB::table('penginapan')->insert([
            'nama_penginapan' => $request->nama_penginapan,
            'alamat' => $request->alamat,
            'jenis' => $request->jenis,
            'harga_per_malam' => $request->harga_per_malam,
            'fasilitas' => $request->fasilitas,
            'jumlah_kamar' => $request->jumlah_kamar,
            'foto' => $namaFoto,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/Admin/kelolaPenginapan')
            ->with('success', 'Data penginapan berhasil ditambahkan');
    }


    // =========================
    // FORM EDIT (ADMIN)
    // =========================
    public function edit($id)
    {
        $penginapan = DB::table('penginapan')
            ->where('id', $id)
            ->first();

        return view('admin.penginapan.editpenginapan', compact('penginapan'));
    }

    // =========================
    // UPDATE DATA (ADMIN)
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_penginapan' => 'required',
            'alamat' => 'required',
            'jenis' => 'required',
            'harga_per_malam' => 'required|numeric',
            'jumlah_kamar' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'nama_penginapan' => $request->nama_penginapan,
            'alamat' => $request->alamat,
            'jenis' => $request->jenis,
            'harga_per_malam' => $request->harga_per_malam,
            'fasilitas' => $request->fasilitas,
            'jumlah_kamar' => $request->jumlah_kamar,
            'updated_at' => now(),
        ];

        if ($request->hasFile('foto')) {
            $namaFoto = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('foto_penginapan'), $namaFoto);
            $data['foto'] = $namaFoto;
        }

        DB::table('penginapan')
            ->where('id', $id)
            ->update($data);

        return redirect('/Admin/kelolaPenginapan')
            ->with('success', 'Data penginapan berhasil diperbarui');
    }


    // =========================
    // HAPUS DATA (ADMIN)
    // =========================
    public function destroy($id)
    {
        DB::table('penginapan')
            ->where('id', $id)
            ->delete();

        return redirect('/Admin/kelolaPenginapan')
            ->with('success', 'Data penginapan berhasil dihapus');
    }
}
