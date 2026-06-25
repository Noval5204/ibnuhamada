<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoVideo extends Model
{
    protected $table = 'foto_videos';

    protected $fillable = [
        'judul',
        'file',
        'tipe'
    ];
}
