<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'alamat',
        'kelas',
        'no_hp',
        'tanggal_lahir',
        'nama_orang_tua',
    ];
}
