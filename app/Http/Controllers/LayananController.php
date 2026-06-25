<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::all();

        return view('layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('layanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'nomor_hp' => 'required',
            'email' => 'required|email',
            'profil_singkat' => 'required',
        ]);

        Layanan::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'nomor_hp' => $request->nomor_hp,
            'email' => $request->email,
            'profil_singkat' => $request->profil_singkat,
        ]);

        return redirect()
            ->route('layanan.index')
            ->with('success', 'Data berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        Layanan::destroy($id);

        return redirect()
            ->route('layanan.index')
            ->with('success', 'Data berhasil dihapus!');
    }
}
