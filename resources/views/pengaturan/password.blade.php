@extends('layouts.app')

@section('title', 'Password')

@section('content')

<div style="max-width:700px;margin:auto;">

    <h1 style="
        font-size:35px;
        color:#166534;
        margin-bottom:30px;
    ">
        🔑 Ganti Password
    </h1>

    <form>

        <div style="margin-bottom:20px;">
            <label>Password Lama</label>

            <input type="password" style="
                width:100%;
                padding:15px;
                border-radius:15px;
                border:1px solid #ddd;
                margin-top:10px;
            ">
        </div>

        <div style="margin-bottom:20px;">
            <label>Password Baru</label>

            <input type="password" style="
                width:100%;
                padding:15px;
                border-radius:15px;
                border:1px solid #ddd;
                margin-top:10px;
            ">
        </div>

        <button style="
            background:#2563eb;
            color:white;
            border:none;
            padding:15px 30px;
            border-radius:15px;
            font-weight:bold;
        ">
            Update Password
        </button>

    </form>

</div>

@endsection