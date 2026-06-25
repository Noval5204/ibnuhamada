<?php

namespace App\Http\Controllers;

use App\Models\ArsipanLKS;
use Illuminate\Http\Request;

class ArsipanLKSController extends Controller
{
    public function index()
    {
        // Mengambil semua data untuk masing-masing bagian
        $semuaArsip = ArsipanLKS::latest()->get();
        $arsipanA = ArsipanLKS::where('nama_file', 'LIKE', '%Kelas A%')->get();
        $arsipanB = ArsipanLKS::where('nama_file', 'LIKE', '%Kelas B%')->get();

        return view('arsipan.index', compact('semuaArsip', 'arsipanA', 'arsipanB'));
    }

    public function kelasA()
    {
        $arsipan = ArsipanLKS::where('nama_file', 'LIKE', '%Kelas A%')->orWhere('nama_file', 'LIKE', '%kelas a%')->latest()->get();
        return view('arsipan-lks.kelas-a', compact('arsipan'));
    }

    public function kelasB()
    {
        $arsipan = ArsipanLKS::where('nama_file', 'LIKE', '%Kelas B%')->orWhere('nama_file', 'LIKE', '%kelas b%')->latest()->get();
        return view('arsipan-lks.kelas-b', compact('arsipan'));
    }
}
