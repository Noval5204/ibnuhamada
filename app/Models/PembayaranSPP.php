<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranSPP extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'pembayaran_spp';

    // Kolom yang boleh diisi
    protected $fillable = [
        'siswa_id',
        'bulan',
        'tahun',
        'jumlah',
        'status',
        'tanggal_bayar'
    ];

    // Casting tipe data (supaya tanggal_bayar bisa diformat)
    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'jumlah'        => 'decimal:0',
        'tahun'         => 'integer',
    ];

    // Relasi ke tabel Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Scope untuk ambil data bulan ini
    public function scopeBulanIni($query)
    {
        return $query->where('tahun', date('Y'))
            ->where('bulan', date('F'));
    }
}
