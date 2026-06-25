<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrasi extends Model
{
    protected $table = 'administrasi';

    protected $fillable = [
        'nama',
        'keperluan'
    ];
}
