<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/** Akun admin dan siswa. */
class User extends Authenticatable
{
    // role sengaja tidak fillable agar pendaftar tidak bisa menjadi admin
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed'];
}
