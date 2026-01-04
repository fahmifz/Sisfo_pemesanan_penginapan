<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

public function login(Request $request)
{
    $user = User::where('username', $request->username)->first();

    if ($user && Hash::check($request->password, $user->password)) {

        session([
            'login' => true,
            'id'    => $user->id,
            'nama'  => $user->nama_lengkap,
            'role'  => $user->role,
        ]);

        return $user->role == 'Admin'
            ? redirect('/dashboard')
            : redirect('/user');
    }

    return back()->with('error', 'Username atau password salah');
}
