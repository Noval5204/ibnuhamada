<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    // Halaman tambah siswa
    public function create()
    {
        return view('peserta-didik.create');
    }

    // Simpan siswa
    public function store(Request $request)
    {
        $request->validate([

            'nama' => 'required',

            'kelas' => 'required',

            'jenis_kelamin' => 'required',

            'tanggal_lahir' => 'required',

            'alamat' => 'required',

        ]);

        Siswa::create([

            'nama'            => $request->nama,

            'kelas'           => strtoupper($request->kelas),

            'jenis_kelamin'   => $request->jenis_kelamin,

            'tanggal_lahir'   => $request->tanggal_lahir,

            'alamat'          => $request->alamat,

        ]);

        return back()->with(
            'success',
            'Peserta didik berhasil ditambahkan!'
        );
    }
}
