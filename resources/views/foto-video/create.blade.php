@extends('layouts.app')
@section('title', 'Upload Media')

@section('content')
<style>
    .glass-form {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(10px);
    }

    input {
        background: rgba(0, 0, 0, 0.2) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #fff !important;
        transition: 0.3s;
    }

    input:focus {
        border-color: #d4af37 !important;
        outline: none;
        box-shadow: 0 0 10px rgba(212, 175, 55, 0.2);
    }

    .btn-upload {
        background: linear-gradient(135deg, #d4af37, #997d26);
        color: #000;
        padding: 14px 40px;
        border: none;
        border-radius: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-upload:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
    }
</style>

<div style="padding: 20px; max-width: 600px; margin: 0 auto; color: #f8f3e6;">
    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="color: #d4af37; font-size: 2rem; font-weight: 800;">📸 Upload Media Baru</h2>
        <p style="color: rgba(255,255,255,0.5);">Tambahkan foto atau video kegiatan ke galeri.</p>
    </div>

    <div class="glass-form">
        {{-- Pastikan action menggunakan route yang benar --}}
        <form action="{{ route('foto-video.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom: 25px;">
                <label style="color: #d4af37; font-weight: 600; display: block; margin-bottom: 10px;">Judul
                    Media</label>
                <input type="text" name="judul" required style="width: 100%; padding: 15px; border-radius: 12px;"
                    placeholder="Contoh: Kegiatan Maulid Nabi 2026">
            </div>

            <div style="margin-bottom: 30px;">
                <label style="color: #d4af37; font-weight: 600; display: block; margin-bottom: 10px;">Pilih File</label>
                <div
                    style="background: rgba(255,255,255,0.05); padding: 20px; border-radius: 12px; border: 2px dashed rgba(212,175,55,0.3);">
                    <input type="file" name="file" required style="width: 100%; border: none !important;">
                </div>
            </div>

            <div style="display: flex; gap: 15px; justify-content: flex-end;">
                <a href="{{ route('foto-video.index') }}"
                    style="color: #fff; text-decoration: none; padding: 14px; font-weight: 600;">Batal</a>
                <button type="submit" class="btn-upload">🚀 Publish Media</button>
            </div>
        </form>
    </div>
</div>
@endsection