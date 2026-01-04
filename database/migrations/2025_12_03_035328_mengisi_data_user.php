<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('data_user')->insert([
            [
                'nama_user'  => 'Admin',
                'username'   => 'admin',
                'email'      => 'admin@gmail.com',
                'password'   => Hash::make('admin123'),
                'role'       => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_user'  => 'User',
                'username'   => 'user',
                'email'      => 'user@gmail.com',
                'password'   => Hash::make('user123'),
                'role'       => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        DB::table('data_user')
            ->whereIn('username', ['admin', 'user'])
            ->delete();
    }
};
