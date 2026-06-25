@extends('layouts.app')
@section('title', 'Data Berita')

@section('content')
<style>
    .news-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .news-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(212, 175, 55, 0.15);
        border-radius: 20px;
        padding: 20px;
        transition: 0.3s;
        display: flex;
        flex-direction: column;
    }

    .news-card:hover {
        border-color: #d4af37;
        transform: translateY(-5px);
    }

    .news-title {
        color: #d4af37;
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 10px;
        display: block;
    }

    .news-excerpt {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
        margin-bottom: 20px;
        line-height: 1.5;
    }

    .btn-action {
        font-size: 0.8rem;
        text-decoration: none;
        margin-right: 10px;
        padding: 5px 10px;
        border-radius: 6px;
    }
</style>

<div style="padding:20px;color:#f8f3e6;">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;">

        <div>
            <h2 style="color:#d4af37;font-size:28px;font-weight:700;">
                📰 Berita Terbaru
            </h2>

            <p style="color:rgba(255,255,255,.5);">
                Informasi terbaru dari TPQ Al-Itisham Ibnu Hamada.
            </p>
        </div>

        {{-- HANYA ADMIN --}}
        @auth
        <a href="{{ route('berita.create') }}" style="
                background:#d4af37;
                color:#000;
                padding:12px 24px;
                border-radius:12px;
                font-weight:700;
                text-decoration:none;
            ">
            <i class="fas fa-plus-circle"></i>
            Tambah Berita
        </a>
        @endauth

    </div>

    <div class="news-grid">

        @forelse($beritas as $item)

        <div class="news-card">

            <span class="news-title">
                {{ $item->judul }}
            </span>

            <p class="news-excerpt">
                {{ Str::limit($item->isi, 100) }}
            </p>

            <div style="
                border-top:1px solid rgba(255,255,255,.1);
                padding-top:15px;
                margin-top:auto;
                display:flex;
                align-items:center;
                flex-wrap:wrap;
                gap:10px;
            ">

                {{-- SEMUA ORANG BOLEH BACA --}}
                <a href="{{ route('berita.show', $item->id) }}" style="color:#d4af37;" class="btn-action">
                    <i class="fas fa-book-open"></i>
                    Baca Selengkapnya
                </a>

                {{-- HANYA ADMIN --}}
                @auth

                <a href="{{ route('berita.edit', $item->id) }}" style="color:#3b82f6;" class="btn-action">
                    <i class="fas fa-pen"></i>
                    Edit
                </a>

                <form action="{{ route('berita.destroy', $item->id) }}" method="POST"
                    onsubmit="return confirm('Hapus berita ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" style="
                            background:none;
                            border:none;
                            color:#ff4d4d;
                            cursor:pointer;
                        " class="btn-action">

                        <i class="fas fa-trash"></i>
                        Hapus

                    </button>

                </form>

                @endauth

            </div>

        </div>

        @empty

        <p style="color:rgba(255,255,255,.4);">
            Belum ada berita yang diterbitkan.
        </p>

        @endforelse

    </div>

</div>
@endsection