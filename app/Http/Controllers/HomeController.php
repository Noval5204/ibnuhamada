<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Menangani logika pengalihan berdasarkan status login.
     */
    public function index(Request $request)
    {
        // Jika sudah login, langsung ke dashboard (bukan animasi)
        if (Auth::check()) {
            if (Auth::user()->role === 'admin') return view('admin.dashboard');
            return view('home');
        }

        // CEK: Apakah user pernah melihat animasi?
        if (!$request->session()->has('already_seen_animation')) {
            // Jika belum, set session agar nanti tidak muncul lagi
            $request->session()->put('already_seen_animation', true);

            // PASTI MENAMPILKAN ANIMASI
            return view('welcome');
        }

        // Jika sudah pernah lihat, arahkan ke publik
        return view('home.publik');
    }
}
