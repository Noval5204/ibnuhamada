<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = [
        'nama',
        'jabatan',
        'nomor_hp',
        'email',
        'avatar',
        'profil_singkat'
    ];
}
