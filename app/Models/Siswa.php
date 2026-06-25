<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $fillable = [
        'nama_siswa',
        'kelas',
        'alamat',
        'tanggal_lahir',
        'nama_orang_tua',
        'kontak_ortu',
        'nisn',
        'jenis_kelamin' // Tambahkan dua ini
    ];

    // Relasi ke pembayaran
    public function pembayaran()
    {
        return $this->hasMany(PembayaranSPP::class, 'siswa_id');
    }
}
