<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArsipanLKS extends Model
{
    use HasFactory;

    protected $table = 'arsipan_lks';

    protected $fillable = [
        'nama_file',
        'file',
    ];
}
