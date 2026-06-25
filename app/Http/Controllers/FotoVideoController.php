<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FotoVideo;

class FotoVideoController extends Controller
{
    public function index()
    {
        $media = FotoVideo::latest()->get();

        return view('foto-video.index', compact('media'));
    }

    public function create()
    {
        return view('foto-video.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'file' => 'required|file'
        ]);

        $file = $request->file('file')->store('media', 'public');

        FotoVideo::create([
            'judul' => $request->judul,
            'file' => $file
        ]);

        return redirect('/foto-video')->with('success', 'Media berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $media = FotoVideo::findOrFail($id);

        $media->delete();

        return redirect('/foto-video')->with('success', 'Media berhasil dihapus');
    }
}
