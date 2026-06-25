@extends('layouts.app')
@section('title', 'Tambah Berita Baru')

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

    input,
    textarea {
        background: rgba(0, 0, 0, 0.2) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #fff !important;
        transition: 0.3s;
    }

    input:focus,
    textarea:focus {
        border-color: #d4af37 !important;
        outline: none;
        box-shadow: 0 0 10px rgba(212, 175, 55, 0.2);
    }

    .btn-save {
        background: linear-gradient(135deg, #d4af37, #997d26);
        color: #000;
        transition: 0.3s;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
    }
</style>

<div style="padding: 20px; max-width: 800px; margin: 0 auto; color: #f8f3e6;">
    <div style="margin-bottom: 30px; text-align: center;">
        <h2 style="color: #d4af37; font-size: 2rem; font-weight: 800;">✨ Tulis Berita Baru</h2>
        <p style="color: rgba(255,255,255,0.5);">Bagikan informasi terbaru Yayasan & TPQ Al-Itisham.</p>
    </div>

    <div class="glass-form">
        <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 600; color: #d4af37;">Judul
                    Berita</label>
                <input type="text" name="judul" required style="width: 100%; padding: 15px; border-radius: 12px;"
                    placeholder="Tulis judul yang menarik...">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 600; color: #d4af37;">Isi Berita</label>
                <textarea name="isi" rows="8" required
                    style="width: 100%; padding: 15px; border-radius: 12px; resize: none;"
                    placeholder="Tulis konten berita lengkap di sini..."></textarea>
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 600; color: #d4af37;">Gambar
                    Utama</label>
                <div
                    style="border: 2px dashed rgba(212, 175, 55, 0.3); padding: 20px; border-radius: 12px; text-align: center; cursor: pointer;">
                    <input type="file" name="gambar" accept="image/*" style="width: 100%;">
                </div>
            </div>

            <div style="display: flex; gap: 15px; justify-content: flex-end;">
                <a href="{{ route('berita.index') }}"
                    style="padding: 14px 30px; color: #fff; text-decoration: none; font-weight: 600;">Batal</a>
                <button type="submit" class="btn-save"
                    style="padding: 14px 40px; border: none; border-radius: 12px; font-size: 16px; font-weight: 800; cursor: pointer;">
                    Publish Berita
                </button>
            </div>
        </form>
    </div>
</div>
@endsection