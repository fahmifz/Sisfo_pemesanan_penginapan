<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UlasanController extends Controller
{
    public function index()
    {
        $ulasan = DB::table('ulasan')
            ->join('penginapan', 'ulasan.penginapan_id', '=', 'penginapan.id')
            ->join('data_user', 'ulasan.user_id', '=', 'data_user.id')
            ->select(
                'ulasan.id',
                'penginapan.nama_penginapan',
                'data_user.nama_user',
                'ulasan.rating',
                'ulasan.komentar',
                'ulasan.created_at'
            )
            ->orderBy('ulasan.created_at', 'desc')
            ->get();

        return view('admin.ulasan.index', compact('ulasan'));
    }

    public function hapus($id)
    {
        DB::table('ulasan')->where('id', $id)->delete();

        return redirect('/admin/ulasan')
            ->with('success', 'Ulasan berhasil dihapus');
    }

}
