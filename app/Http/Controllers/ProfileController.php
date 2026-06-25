<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Menampilkan Halaman Profil
     */
    public function index()
    {
        // Mengambil data user yang sedang login saat ini
        $user = Auth::user();

        // Mengirim data user ke view profile di folder pengaturan
        return view('pengaturan.profile', compact('user'));
    }

    /**
     * Memproses Penyimpanan Perubahan Data Teks (Tanpa Upload Foto Manual)
     */
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Validasi Input data teks saja
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'nidn' => ['nullable', 'string', 'max:50'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Alamat email ini sudah digunakan oleh akun lain.',
        ]);

        // 2. Eksekusi update data teks ke database
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'nidn' => $request->nidn,
            'no_hp' => $request->no_hp,
        ]);

        // 3. Kembali ke halaman profile dengan status sukses
        return redirect()->back()->with('status', 'Profil berhasil diperbarui!');
    }
}
