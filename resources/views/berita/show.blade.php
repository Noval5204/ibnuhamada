@extends('layouts.app')
@section('title', 'Detail Berita')

@section('content')
<style>
    .news-container {
        max-width: 800px;
        margin: 20px auto;
        color: #f8f3e6;
    }

    .content-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(212, 175, 55, 0.1);
        border-radius: 24px;
        padding: 40px;
        backdrop-filter: blur(10px);
    }

    .news-image {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        border-radius: 20px;
        margin-bottom: 30px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }
</style>

<div class="news-container">
    <a href="{{ route('berita.index') }}"
        style="color: #d4af37; text-decoration: none; font-size: 0.9rem; margin-bottom: 20px; display: inline-block;">
        ← Kembali ke Daftar Berita
    </a>

    <div class="content-card">
        <h1 style="color: #d4af37; font-size: 2.5rem; font-weight: 800; margin-bottom: 20px; line-height: 1.2;">
            {{ $berita->judul }}
        </h1>

        @if($berita->gambar)
        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="news-image">
        @endif

        <div style="font-size: 1.1rem; line-height: 1.8; color: rgba(255,255,255,0.8); text-align: justify;">
            {!! nl2br(e($berita->isi)) !!}
        </div>
    </div>
</div>
@endsection