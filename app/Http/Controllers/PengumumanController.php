<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengumuman;

class PengumumanController extends Controller
{
    // List pengumuman
    public function index()
    {
        $pengumuman = Pengumuman::latest()->get();

        return view('pengumuman.index', compact('pengumuman'));
    }

    // Form tambah
    public function create()
    {
        return view('pengumuman.create');
    }

    // Simpan
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi'   => 'required',
        ]);

        Pengumuman::create([
            'judul' => $request->judul,
            'isi'   => $request->isi,
        ]);

        return redirect('/pengumuman')
            ->with('success', 'Pengumuman berhasil dibuat');
    }

    // Hapus
    public function destroy($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        $pengumuman->delete();

        return back()->with(
            'success',
            'Pengumuman berhasil dihapus'
        );
    }
}
