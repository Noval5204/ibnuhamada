@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div style="max-width: 480px; margin: 30px auto; padding: 10px;">

    <div style="background: linear-gradient(135deg, rgba(255,255,255,.04), rgba(255,255,255,.01));
        border: 1px solid rgba(212,175,55,.25);
        padding: 40px 30px;
        border-radius: 24px;
        text-align: center;
        backdrop-filter: blur(20px);">

        <h2 style="color:#d4af37; margin-bottom:10px;">Daftar Akun</h2>
        <p style="color:rgba(255,255,255,0.5); margin-bottom:25px;">
            Buat akun untuk mengakses sistem
        </p>

        {{-- FORM REGISTER MANUAL --}}
        <form action="{{ route('register.post') }}" method="POST" style="text-align:left;">
            @csrf

            {{-- NAMA --}}
            <div style="margin-bottom:15px;">
                <label style="color:#d4af37; font-size:13px;">Nama Lengkap</label>
                <input type="text" name="name" required style="width:100%; padding:12px; margin-top:5px;
                    background:rgba(0,0,0,0.4); border:1px solid rgba(212,175,55,.2);
                    border-radius:12px; color:#fff;">
            </div>

            {{-- EMAIL --}}
            <div style="margin-bottom:15px;">
                <label style="color:#d4af37; font-size:13px;">Email</label>
                <input type="email" name="email" required style="width:100%; padding:12px; margin-top:5px;
                    background:rgba(0,0,0,0.4); border:1px solid rgba(212,175,55,.2);
                    border-radius:12px; color:#fff;">
            </div>

            {{-- PASSWORD --}}
            <div style="margin-bottom:20px;">
                <label style="color:#d4af37; font-size:13px;">Password</label>
                <input type="password" name="password" required style="width:100%; padding:12px; margin-top:5px;
                    background:rgba(0,0,0,0.4); border:1px solid rgba(212,175,55,.2);
                    border-radius:12px; color:#fff;">
            </div>

            <button type="submit" style="width:100%;
                background:linear-gradient(135deg,#fff2a3,#d4af37);
                padding:12px;
                border:none;
                border-radius:12px;
                font-weight:bold;">
                Daftar
            </button>
        </form>

        {{-- SOCIAL LOGIN --}}
        <div style="margin-top:20px;">
            <p style="color:rgba(255,255,255,0.4); font-size:12px;">Atau daftar dengan</p>

            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-top:10px;">
                <a href="{{ url('/auth/google') }}"
                    style="padding:10px; border:1px solid rgba(255,255,255,0.1); border-radius:10px;">
                    <i class="fab fa-google" style="color:#ea4335;"></i>
                </a>

                <a href="{{ url('/auth/apple') }}"
                    style="padding:10px; border:1px solid rgba(255,255,255,0.1); border-radius:10px;">
                    <i class="fab fa-apple"></i>
                </a>

                <a href="{{ url('/auth/google') }}"
                    style="padding:10px; border:1px solid rgba(255,255,255,0.1); border-radius:10px;">
                    <i class="fas fa-envelope-open-text" style="color:#c5221f;"></i>
                </a>
            </div>
        </div>

        <p style="margin-top:20px; color:rgba(255,255,255,0.5); font-size:13px;">
            Sudah punya akun?
            <a href="{{ route('login') }}" style="color:#fff2a3;">Login</a>
        </p>

    </div>
</div>
@endsection