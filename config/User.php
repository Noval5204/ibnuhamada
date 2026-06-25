<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Ini adalah kunci agar kita bisa menyimpan data ke database
    protected $fillable = [
        'name',
        'email',
        'password',
        'provider_name',
        'provider_id',
        'avatar', // 👈 Ini wajib ada agar foto Google tersimpan
        'nidn',
        'no_hp',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
