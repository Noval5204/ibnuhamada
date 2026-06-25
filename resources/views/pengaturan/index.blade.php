@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('content')
<div style="padding: 10px;">

    {{-- Judul Konten Dinamis Berdasarkan URL --}}
    <div style="margin-bottom: 25px;">
        <h2 style="color: #d4af37; font-size: 26px; font-weight: bold; display: flex; align-items: center; gap: 12px;">
            @if(request()->is('profile*'))
            <i class="fas fa-user"></i> Profil Akun Anda
            @elseif(request()->is('ganti-password*'))
            <i class="fas fa-lock"></i> Ganti Password Akun
            @elseif(request()->is('tema*'))
            <i class="fas fa-palette"></i> Pengaturan Tema Website
            @else
            <i class="fas fa-gear"></i> Konfigurasi Pengaturan
            @endif
        </h2>
        <p style="color: rgba(255,255,255,0.6); font-size: 13px; margin-top: 4px;">
            @if(request()->is('profile*')) Kelola informasi biodata dan akun login Anda.
            @elseif(request()->is('ganti-password*')) Amankan akun Anda dengan memperbarui kata sandi secara berkala.
            @elseif(request()->is('tema*')) Kustomisasi warna antarmuka dan visual sistem Al-Itisham.
            @else Silakan pilih salah satu menu kartu di atas untuk mengonfigurasi sistem.
            @endif
        </p>
    </div>

    {{-- Kotak Area Konten Utama (Glassmorphism Sunk Effect) --}}
    <div
        style="background: linear-gradient(135deg, rgba(255, 255, 255, .03), rgba(255, 255, 255, .01)); border: 1px solid rgba(212, 175, 55, .15); padding: 30px; border-radius: 18px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">

        {{-- KONDISI 1: JIKA MEMBUKA PROFILE --}}
        @if(request()->is('profile*'))
        <form action="#" method="POST" style="max-width: 600px;">
            @csrf
            <div style="margin-bottom: 20px;">
                <label
                    style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">Nama
                    Pengguna</label>
                <input type="text" name="name" value="Administrator"
                    style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none;">
            </div>
            <div style="margin-bottom: 25px;">
                <label
                    style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">Alamat
                    Email</label>
                <input type="email" name="email" value="admin@alitisham.com"
                    style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none;">
            </div>
            <button type="submit"
                style="background: linear-gradient(135deg, #fff2a3, #d4af37); color: #000; padding: 12px 25px; border: none; border-radius: 10px; font-weight: bold; font-size: 14px; cursor: pointer; box-shadow: 0 4px 12px rgba(214,175,55,0.2);">
                Simpan Perubahan
            </button>
        </form>

        {{-- KONDISI 2: JIKA MEMBUKA GANTI PASSWORD --}}
        @elseif(request()->is('ganti-password*'))
        <form action="#" method="POST" style="max-width: 600px;">
            @csrf
            <div style="margin-bottom: 20px;">
                <label
                    style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">Password
                    Saat Ini</label>
                <input type="password" name="current_password"
                    style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none;"
                    placeholder="••••••••">
            </div>
            <div style="margin-bottom: 20px;">
                <label
                    style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">Password
                    Baru</label>
                <input type="password" name="new_password"
                    style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none;"
                    placeholder="Minimal 8 karakter">
            </div>
            <div style="margin-bottom: 25px;">
                <label
                    style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">Konfirmasi
                    Password Baru</label>
                <input type="password" name="new_password_confirmation"
                    style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none;"
                    placeholder="Ulangi password baru">
            </div>
            <button type="submit"
                style="background: linear-gradient(135deg, #fff2a3, #d4af37); color: #000; padding: 12px 25px; border: none; border-radius: 10px; font-weight: bold; font-size: 14px; cursor: pointer; box-shadow: 0 4px 12px rgba(214,175,55,0.2);">
                Perbarui Password
            </button>
        </form>

        {{-- KONDISI 3: JIKA MEMBUKA TEMA --}}
        @elseif(request()->is('tema*'))
        <div style="color: rgba(255,255,255,0.8); font-size: 15px;">
            <p style="margin-bottom: 15px;">Pilih preferensi visual sistem Anda:</p>
            <div style="display: flex; gap: 15px;">
                <div
                    style="padding: 15px; border: 2px solid #d4af37; background: #04120d; border-radius: 12px; cursor: pointer; text-align: center; width: 140px;">
                    <i class="fas fa-moon" style="color: #d4af37; font-size: 20px; margin-bottom: 5px;"></i>
                    <span style="display: block; font-size: 13px; font-weight: bold;">Emerald Dark</span>
                </div>
                <div
                    style="padding: 15px; border: 1px solid rgba(255,255,255,0.1); background: #1a1a1a; border-radius: 12px; cursor: pointer; text-align: center; width: 140px; opacity: 0.5;">
                    <i class="fas fa-circle-half-stroke" style="font-size: 20px; margin-bottom: 5px;"></i>
                    <span style="display: block; font-size: 13px;">Pure Dark</span>
                </div>
            </div>
        </div>

        {{-- DEFAULT: JIKA BARU KLIK MENU UTAMA PENGATURAN --}}
        @else
        <div style="text-align: center; padding: 40px 10px; color: rgba(255,255,255,0.4);">
            <i class="fas fa-arrow-pointer"
                style="font-size: 40px; color: #d4af37; margin-bottom: 15px; opacity: 0.6;"></i>
            <p style="font-size: 15px; font-weight: 500;">Silakan klik salah satu menu kartu di atas untuk melihat isi
                detailnya.</p>
        </div>
        @endif

    </div>
</div>
@endsection