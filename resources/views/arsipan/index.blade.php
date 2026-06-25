@extends('layouts.app')

@section('content')
<style>
.container {
    padding: 40px;
    font-family: sans-serif;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

/* Grid 3 kolom agar sesuai dengan gambar Anda */
.card-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.card {
    background: #1a2a24;
    /* Warna gelap agar senada dengan sidebar Anda */
    padding: 20px;
    border-radius: 10px;
    border: 1px solid #d4af37;
}

.card h3 {
    color: #d4af37;
    border-bottom: 2px solid #d4af37;
    padding-bottom: 10px;
}

.btn-add {
    padding: 10px 20px;
    background: #d4af37;
    color: #0b1b14;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
}

ul {
    list-style: none;
    padding: 0;
}

li {
    background: #fff;
    margin-bottom: 8px;
    padding: 10px;
    border-radius: 5px;
    color: #0b1b14;
}
</style>

<div class="container">
    <div class="header">
        <h2 style="color: #d4af37;">Kurikulum TPQ</h2>
        @auth
        <a href="{{ route('arsipan.create') }}" class="btn-add">Tambah Arsipan</a>
        @endauth
    </div>

    <div class="card">
        <h3>Arsipan Kelas A</h3>
        <ul>
            @foreach($arsipanA as $item)
            <li>{{ $item->nama_file }}</li>
            @endforeach
        </ul>
    </div>

    <div class="card">
        <h3>Arsipan Kelas B</h3>
        <ul>
            @foreach($arsipanB as $item)
            <li>{{ $item->nama_file }}</li>
            @endforeach
        </ul>
    </div>
</div>
</div>
@endsection