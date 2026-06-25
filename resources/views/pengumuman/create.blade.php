@extends('layouts.app')

@section('title', 'Tambah Pengumuman')

@section('content')

<h2 style="margin-bottom:25px;">
    📢 Tambah Pengumuman
</h2>

<form action="{{ url('/pengumuman/store') }}" method="POST">

    @csrf

    <div style="margin-bottom:20px;">

        <label>Judul</label>

        <br><br>

        <input type="text" name="judul" style="
                width:100%;
                padding:14px;
                border-radius:12px;
                border:1px solid #ccc;
            ">

    </div>

    <div style="margin-bottom:20px;">

        <label>Isi Pengumuman</label>

        <br><br>

        <textarea name="isi" style="
                width:100%;
                height:200px;
                padding:14px;
                border-radius:12px;
                border:1px solid #ccc;
            "></textarea>

    </div>

    <button type="submit" style="
            background:#16a34a;
            color:white;
            border:none;
            padding:14px 30px;
            border-radius:50px;
            font-weight:bold;
        ">
        🚀 Posting
    </button>

</form>

@endsection