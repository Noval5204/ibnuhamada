<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Absensi;

class AbsensiController extends Controller
{
    public function index($kelas = 'kelas-a')
    {
        $kelasFormat = strtoupper(str_replace('-', ' ', $kelas));

        // Menggunakan 'nama_siswa' sesuai struktur tabel Anda
        $siswa = Siswa::where('kelas', $kelasFormat)
            ->orderBy('nama_siswa', 'asc')
            ->get();

        return view('absensi.index', compact('siswa', 'kelasFormat'));
    }

    public function store(Request $request)
    {
        if (!$request->has('status')) {
            return redirect()->back()->with('error', 'Pilih status absensi.');
        }

        foreach ($request->status as $siswaId => $status) {
            Absensi::updateOrCreate(
                ['siswa_id' => $siswaId, 'tanggal' => date('Y-m-d')],
                ['status' => $status]
            );
        }

        return redirect()->back()->with('success', 'Absensi berhasil disimpan.');
    }
}
