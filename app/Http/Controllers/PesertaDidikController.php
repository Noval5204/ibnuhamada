<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class PesertaDidikController extends Controller
{
    public function index()
    {
        // Mengambil data dan mengelompokkannya berdasarkan kelas
        $siswa = \App\Models\Siswa::orderBy('nama_siswa')->get()->groupBy('kelas');
        return view('peserta-didik.index', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_siswa' => 'required',
            'kelas' => 'required',
        ]);

        Siswa::create($request->all());
        return redirect('/peserta-didik')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $siswa = \App\Models\Siswa::findOrFail($id);
        return view('peserta-didik.edit', compact('siswa'));
    }

    public function update(Request $request, $id)
    {
        // Menangani proses simpan saat edit data
        $siswa = Siswa::findOrFail($id);
        $siswa->update($request->all());
        return redirect()->route('peserta-didik.index')->with('success', 'Data berhasil diupdate.');
    }

    public function destroy($id)
    {
        // Hanya satu fungsi destroy di sini
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect()->route('peserta-didik.index')->with('success', 'Data berhasil dihapus.');
    }
}
