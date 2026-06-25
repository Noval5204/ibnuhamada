@extends('layouts.app')

@section('title', 'Profile Akun')

@section('content')
<div style="max-width: 750px; margin: 0 auto; padding: 10px;">

    {{-- Header Judul --}}
    <div style="margin-bottom: 25px;">
        <h2 style="color: #d4af37; font-size: 24px; font-weight: bold; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-user-circle"></i> Profil Akun Anda
        </h2>
        <p style="color: rgba(255,255,255,0.6); font-size: 13px; margin-top: 4px;">
            Kelola informasi biodata, nomor induk guru, dan kontak person Anda yang terdaftar.
        </p>
    </div>

    {{-- Wadah Form Utama 3D Glassmorphism --}}
    <div
        style="background: linear-gradient(135deg, rgba(255, 255, 255, .04), rgba(255, 255, 255, .01)); border: 1px solid rgba(212, 175, 55, .2); border-bottom: 3px solid rgba(212, 175, 55, .3); padding: 30px; border-radius: 18px; box-shadow: 0 12px 28px rgba(0,0,0,0.4);">

        {{-- Mengarahkan action form ke fungsi update di ProfileController --}}
        <form action="{{ action([App\Http\Controllers\ProfileController::class, 'update']) }}" method="POST">
            @csrf

            <div style="display: flex; flex-wrap: wrap; gap: 35px; align-items: flex-start;">

                {{-- SISI KIRI: FOTO PROFIL OTOMATIS GOOGLE --}}
                <div
                    style="flex: 1; min-width: 200px; text-align: center; background: rgba(0,0,0,0.2); padding: 35px 25px; border-radius: 15px; border: 1px solid rgba(212, 175, 55, 0.15);">
                    <div style="position: relative; width: 130px; height: 130px; margin: 0 auto 15px auto;">

                        {{-- Logika Foto Otomatis: Prioritas utama link avatar Google --}}
                        @php
                        $userFoto = Auth::user()?->avatar;

                        if (!$userFoto) {
                        $userFoto = 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()?->name ?? 'Admin') .
                        '&background=d4af37&color=000&size=128';
                        }
                        @endphp

                        <img src="{{ $userFoto }}" alt="Foto Profil"
                            style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 3px solid #d4af37; box-shadow: 0 4px 15px rgba(0,0,0,0.5);">
                    </div>

                    <h4 style="color: #d4af37; font-size: 16px; margin-bottom: 5px; font-weight: bold;">
                        {{ Auth::user()?->name ?? 'Admin' }}
                    </h4>
                    <p style="color: rgba(255,255,255,0.4); font-size: 12px;">Foto terhubung otomatis dengan akun Google
                        Anda</p>
                </div>

                {{-- SISI KANAN: DATA FORM INPUT --}}
                <div style="flex: 2; min-width: 300px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">

                    {{-- Nama Lengkap --}}
                    <div style="grid-column: span 2;">
                        <label
                            style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">Nama
                            Lengkap</label>
                        <input type="text" name="name" value="{{ Auth::user()?->name ?? 'Admin' }}"
                            style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none; font-size: 14px;"
                            required>
                    </div>

                    {{-- NIDN / Nomor Induk Guru --}}
                    <div>
                        <label
                            style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">NIDN
                            / No. Induk Guru</label>
                        <input type="text" name="nidn" value="{{ Auth::user()?->nidn }}"
                            style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none; font-size: 14px;"
                            placeholder="Masukkan nomor induk...">
                    </div>

                    {{-- Kontak Person --}}
                    <div>
                        <label
                            style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">Kontak
                            Person (WhatsApp)</label>
                        <input type="text" name="no_hp" value="{{ Auth::user()?->no_hp }}"
                            style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none; font-size: 14px;"
                            placeholder="Contoh: 0857xxxxxxxx">
                    </div>

                    {{-- Email --}}
                    <div style="grid-column: span 2; margin-bottom: 5px;">
                        <label
                            style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">Alamat
                            Email</label>
                        <input type="email" name="email" value="{{ Auth::user()?->email ?? 'admin@gmail.com' }}"
                            style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none; font-size: 14px;"
                            required>
                    </div>

                    {{-- Tombol Aksi Akhir --}}
                    <div
                        style="grid-column: span 2; display: flex; justify-content: flex-end; margin-top: 10px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 20px;">
                        <button type="submit"
                            style="background: linear-gradient(135deg, #fff2a3, #d4af37); color: #000; padding: 12px 25px; border: none; border-radius: 10px; font-weight: bold; font-size: 14px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(214,175,55,0.2);">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>

                </div>

            </div>

        </form>
    </div>
</div>
@endsection