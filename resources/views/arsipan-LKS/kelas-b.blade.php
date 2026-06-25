@extends('layouts.app')

@section('content')
<style>
    .container {
        padding: 40px;
        font-family: sans-serif;
    }

    .page-header {
        border-bottom: 3px solid #d4af37;
        margin-bottom: 30px;
        padding-bottom: 10px;
    }

    .list-group {
        list-style: none;
        padding: 0;
    }

    .list-item {
        background: #fff;
        margin-bottom: 15px;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid #ddd;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: 0.3s;
    }

    .list-item:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .btn-download {
        padding: 8px 15px;
        background: #0b1b14;
        color: #d4af37;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
    }
</style>

<div class="container">
    <div class="page-header">
        <h1>Arsipan Kelas B</h1>
    </div>

    <ul class="list-group">
        @forelse($arsipan as $item)
        <li class="list-item">
            <span>{{ $item->nama_file }}</span>
            <a href="#" class="btn-download">Unduh</a>
        </li>
        @empty
        <p>Tidak ada arsipan untuk Kelas B.</p>
        @endforelse
    </ul>
</div>
@endsection