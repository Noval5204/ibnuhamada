@extends('layouts.app')

@section('title', 'Login Sistem')

@section('content')

<div style="max-width: 480px; margin: 30px auto; padding: 10px;">

    <div style="background: rgba(255,255,255,0.03);
        border:1px solid rgba(212,175,55,0.25);
        padding:40px 30px;
        border-radius:24px;
        text-align:center;">

        {{-- LOGO --}}
        <img src="{{ asset('images/logo.png') }}"
            onerror="this.src='https://placehold.co/100x100/0b1b14/d4af37?text=TPQ';"
            style="width:90px; margin-bottom:15px; border-radius:12px;">

        <h2 style="color:#d4af37;">Selamat Datang</h2>
        <p style="color:rgba(255,255,255,0.5); font-size:13px;">
            Masuk untuk mengelola sistem yayasan
        </p>

        {{-- ERROR --}}
        @if ($errors->any())
        <div style="background:#3a0f0f; color:#ffb4b4; padding:10px;
            border-radius:10px; margin-top:15px; text-align:left;">
            @foreach($errors->all() as $error)
            <div>• {{ $error }}</div>
            @endforeach
        </div>
        @endif

        {{-- FORM LOGIN --}}
        <form method="POST" action="{{ url('/login') }}" style="text-align:left; margin-top:20px;">
            @csrf

            <label style="color:#d4af37;">Email</label>
            <input type="email" name="email" required style="width:100%; padding:12px; margin:8px 0;
                border-radius:10px; background:#111;
                color:white; border:1px solid #333;">

            <label style="color:#d4af37;">Password</label>
            <input type="password" name="password" required style="width:100%; padding:12px; margin:8px 0;
                border-radius:10px; background:#111;
                color:white; border:1px solid #333;">

            <button type="submit" style="width:100%; margin-top:15px;
                padding:12px; background:#d4af37;
                border:none; border-radius:10px; font-weight:bold;">
                Login
            </button>
        </form>

        {{-- SOCIAL LOGIN --}}
        <div style="margin-top:20px; display:grid; grid-template-columns:repeat(3,1fr); gap:10px;">

            {{-- GOOGLE --}}
            <a href="{{ url('/auth/google') }}" style="padding:12px; background:#111; border:1px solid #333;
               border-radius:10px; text-decoration:none; color:white;">
                <i class="fab fa-google" style="color:#ea4335; font-size:18px;"></i>
            </a>

            {{-- APPLE (iOS) --}}
            <a href="{{ url('/auth/apple') }}" style="padding:12px; background:#111; border:1px solid #333;
               border-radius:10px; text-decoration:none; color:white;">
                <i class="fab fa-apple" style="font-size:18px;"></i>
            </a>

            {{-- GMAIL (alias Google) --}}
            <a href="{{ url('/auth/google') }}" style="padding:12px; background:#111; border:1px solid #333;
               border-radius:10px; text-decoration:none; color:white;">
                <i class="fas fa-envelope-open-text" style="color:#c5221f; font-size:17px;"></i>
            </a>

        </div>

        {{-- REGISTER --}}
        <div style="margin-top:20px; font-size:13px; color:rgba(255,255,255,0.6);">
            Belum punya akun?
            <a href="{{ url('/register') }}" style="color:#d4af37;">
                Daftar disini
            </a>
        </div>

    </div>
</div>

@endsection