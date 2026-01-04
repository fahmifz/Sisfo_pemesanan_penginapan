<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginModel extends Model
{
    use HasFactory;

    protected $table = 'data_user'; // nama tabel di database

    protected $fillable = [
        'nama_user',
        'username',
        'password',
        'email',
        'role'
    ];

    protected $hidden = [
        'password'
    ];

    public $timestamps = true;
}
