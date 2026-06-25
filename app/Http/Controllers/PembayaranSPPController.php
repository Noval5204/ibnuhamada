<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\PembayaranSPP;

class PembayaranSPPController extends Controller
{
    // Method yang dicari oleh rute /administrasi/spp
    public function index()
    {
        // Mengambil semua data pembayaran
        $pembayaran = PembayaranSPP::with('siswa')->latest()->get();
        return view('administrasi.spp.index', compact('pembayaran'));
    }

    public function create()
    {
        $siswa = Siswa::orderBy('kelas')->orderBy('nama_siswa')->get();
        return view('administrasi.spp.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'bulan'    => 'required',
        ]);

        PembayaranSPP::create([
            'siswa_id'      => $request->siswa_id,
            'bulan'         => $request->bulan,
            'tahun'         => date('Y'),
            'jumlah'        => 50000, // Sesuaikan dengan nominal SPP Anda
            'status'        => 'Lunas',
            'tanggal_bayar' => now(),
        ]);

        return redirect('/administrasi/spp')->with('success', 'Pembayaran berhasil disimpan.');
    }

    public function belumBayar()
    {
        $bulanIni = date('F');
        $tahunIni = date('Y');

        $belumBayar = Siswa::whereDoesntHave('pembayaran', function ($q) use ($bulanIni, $tahunIni) {
            $q->where('bulan', $bulanIni)->where('tahun', $tahunIni);
        })
            ->orderBy('kelas')
            ->orderBy('nama_siswa')
            ->get()
            ->groupBy('kelas');

        return view('administrasi.spp.belum-bayar', compact('belumBayar'));
    }
}
