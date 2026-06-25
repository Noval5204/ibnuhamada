@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')

<h2 style="margin-bottom:25px;">
    📢 Pengumuman
</h2>

{{-- HANYA ADMIN --}}
@auth
<a href="{{ route('pengumuman.create') }}" style="
    background:#16a34a;
    color:white;
    padding:12px 25px;
    border-radius:50px;
    display:inline-block;
    margin-bottom:25px;
    text-decoration:none;
">
    <i class="fas fa-plus-circle"></i>
    Buat Pengumuman
</a>
@endauth


@foreach($pengumuman as $item)

<div style="
    background:white;
    color:#111;
    padding:25px;
    border-radius:20px;
    margin-bottom:20px;
">

    <h3 style="color:#166534;">
        {{ $item->judul }}
    </h3>

    <br>

    <p>
        {{ $item->isi }}
    </p>

    <br>

    <small style="color:gray;">
        <i class="fas fa-calendar"></i>
        {{ $item->created_at->format('d F Y H:i') }}
    </small>

    {{-- OPSIONAL: ACTION ADMIN --}}
    @auth
    <div style="margin-top:15px; display:flex; gap:10px;">

        <a href="{{ route('pengumuman.edit', $item->id) }}" style="color:#2563eb;">
            <i class="fas fa-pen"></i> Edit
        </a>

        <form action="{{ route('pengumuman.destroy', $item->id) }}" method="POST"
            onsubmit="return confirm('Hapus pengumuman ini?')">

            @csrf
            @method('DELETE')

            <button type="submit" style="background:none;border:none;color:red;cursor:pointer;">
                <i class="fas fa-trash"></i> Hapus
            </button>

        </form>

    </div>
    @endauth

</div>

@endforeach

@endsection