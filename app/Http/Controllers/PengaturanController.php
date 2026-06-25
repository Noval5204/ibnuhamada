<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    // Halaman utama pengaturan
    public function index()
    {
        return view('pengaturan.index');
    }

    // Profil akun
    public function profile()
    {
        return view('pengaturan.profile');
    }

    // Ganti password
    public function password()
    {
        return view('pengaturan.password');
    }

    // Tema website
    public function tema()
    {
        return view('pengaturan.tema');
    }

    // AI Islamic
    public function aiIslamic()
    {
        return redirect('/ai-islamic');
    }

    // Tentang Yayasan
    public function tentang()
    {
        return view('pengaturan.tentang');
    }

    // Logout
    public function logout()
    {
        auth()->logout();

        return redirect('/login')
            ->with('success', 'Berhasil logout');
    }
}
