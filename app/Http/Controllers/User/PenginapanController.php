<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class PenginapanController extends Controller
{
    // tampilkan semua penginapan
    public function index()
    {
        $penginapan = DB::table('penginapan')->get();

        return view('users/pengguna/index', compact('penginapan'));
    }
    // detail penginapan
    public function detail($id)
    {
        $penginapan = DB::table('penginapan')
                        ->where('id', $id)
                        ->first();

        return view('Users/pengguna/detail', compact('penginapan'));
    }
    
}
