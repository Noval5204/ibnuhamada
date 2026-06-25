<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peserta;
use App\Models\Siswa;

class AdministrasiController extends Controller
{
    public function index()
    {
        // 1. Ambil data administrasi untuk tabel
        $administrasi = \App\Models\Administrasi::all();

        // 2. Hitung statistik untuk dashboard
        // Pastikan Nama Modelnya sesuai (Siswa, PembayaranSPP, dll)
        $totalSantri = \App\Models\Siswa::count();
        $sppTerkumpul = \App\Models\PembayaranSPP::where('status', 'Lunas')->sum('jumlah');
        $belumLunas = \App\Models\PembayaranSPP::where('status', 'Belum Lunas')->count();

        // 3. Kirim SEMUA variabel ini ke view
        return view('administrasi.index', compact(
            'administrasi',
            'totalSantri',
            'sppTerkumpul',
            'belumLunas'
        ));
    }

    public function pendaftaran()
    {
        $peserta = Peserta::latest()->get();
        return view('administrasi.pendaftaran', compact('peserta'));
    }

    /**
     * Memproses penyimpanan pendaftaran dengan benar
     */
    public function storePendaftaran(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'nama' => 'required',
            'kelas' => 'required',
        ]);

        // 2. Simpan ke Arsip Peserta
        Peserta::create($request->all());

        // 3. Simpan ke data utama Siswa (Peserta Didik)
        Siswa::create([
            'nama_siswa'    => $request->nama,
            'kelas'         => $request->kelas,
            'alamat'        => $request->alamat,
            'tanggal_lahir' => $request->tanggal_lahir,
            'nama_orang_tua' => $request->nama_orang_tua,
            'kontak_ortu'   => $request->no_hp,
            'nisn'          => $request->nisn,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return redirect()->route('administrasi.peserta-didik')
            ->with('success', 'Data siswa berhasil masuk ke daftar Peserta Didik.');
    }

    public function pesertaDidik()
    {
        $siswa = \App\Models\Siswa::orderBy('kelas')->orderBy('nama_siswa')->get()->groupBy('kelas');
        return view('administrasi.peserta-didik', compact('siswa'));
    }

    public function create()
    {
        return view('administrasi.create');
    }

    public function destroy($id)
    {
        // Cari data berdasarkan ID
        $data = \App\Models\Administrasi::findOrFail($id);

        // Hapus data dari database secara permanen
        $data->delete();

        // Kembali ke halaman dashboard dengan pesan sukses
        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}
