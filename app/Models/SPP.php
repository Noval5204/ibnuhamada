<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SPP extends Model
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

    // Casting tipe data
    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'jumlah'        => 'decimal:0',
        'tahun'         => 'integer',
    ];

    // Relasi ke Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Scope untuk bulan ini
    public function scopeBulanIni($query)
    {
        return $query->where('tahun', date('Y'))
            ->where('bulan', date('F'));
    }
}
