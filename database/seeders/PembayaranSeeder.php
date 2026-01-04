<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pembayaran;

class PembayaranSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['penginapan'=>'Penginapan Deby','nama_pengguna'=>'Debora','email'=>'debora@gmail.com','jumlah'=>350000,'status'=>'pending'],
            ['penginapan'=>'Penginapan Lyan','nama_pengguna'=>'Lyan','email'=>'lyan@gmail.com','jumlah'=>500000,'status'=>'pending'],
            ['penginapan'=>'Penginapan Sari','nama_pengguna'=>'Sari','email'=>'sari@gmail.com','jumlah'=>400000,'status'=>'pending'],
        ];

        foreach($data as $d){
            Pembayaran::create($d);
        }
    }
}
