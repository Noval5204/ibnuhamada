<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    use HasFactory;

    protected $table = 'pengaturans';

    protected $fillable = [
        'nama_website',
        'logo',
        'email',
        'password',
        'telepon',
        'alamat',
        'facebook',
        'instagram',
        'youtube',
        'tentang',
    ];
}
