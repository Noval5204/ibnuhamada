@extends('layouts.app')

@section('title', 'Tema')

@section('content')

<div style="max-width:900px;margin:auto;">

    <h1 style="
        font-size:35px;
        color:#166534;
        margin-bottom:30px;
    ">
        🎨 Pengaturan Tema
    </h1>

    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
        gap:20px;
    ">

        <div style="
            background:#16a34a;
            height:150px;
            border-radius:20px;
        "></div>

        <div style="
            background:#2563eb;
            height:150px;
            border-radius:20px;
        "></div>

        <div style="
            background:#7c3aed;
            height:150px;
            border-radius:20px;
        "></div>

        <div style="
            background:#ef4444;
            height:150px;
            border-radius:20px;
        "></div>

    </div>

</div>

@endsection