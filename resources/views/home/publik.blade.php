@extends('layouts.app')

@section('content')

{{-- CSS KHUSUS HALAMAN INI --}}
<style>
    .btn-add {
        padding: 12px 25px;
        background: #d4af37;
        color: #0b1b14;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
        margin: 10px;
        display: inline-block;
        transition: 0.3s;
    }

    .btn-add:hover {
        background: #b8962c;
        transform: translateY(-2px);
    }
</style>

<div style="text-align: center; padding: 50px;">
    <h1 style="color: #d4af37;">Selamat Datang di TPQ Al-Itisham</h1>
    <p>Silakan pilih akses di bawah ini:</p>
    <br>
    <a href="{{ route('login') }}" class="btn-add">Login Admin/Guru</a>
    <a href="/" class="btn-add" style="background:#fff;">Lihat Profil Publik</a>
</div>

@endsection