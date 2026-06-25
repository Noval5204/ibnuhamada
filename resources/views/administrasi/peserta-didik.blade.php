@extends('layouts.app')

@section('content')
<div class="container" style="color: white; padding: 20px;">
    <h1>Data Peserta Didik</h1>

    @foreach($siswa as $namaKelas => $daftarSiswa)
    <h2 style="margin-top: 30px; background: rgba(255,255,255,0.1); padding: 10px;">{{ $namaKelas }}</h2>
    <table border="1" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: rgba(0,0,0,0.3);">
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>NISN</th>
                <th>Tanggal Lahir</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($daftarSiswa as $s)
            <tr>
                <td>{{ $s->nama_siswa }}</td>
                <td>{{ $s->jenis_kelamin ?? '-' }}</td>
                <td>{{ $s->nisn ?? '-' }}</td>
                <td>{{ $s->tanggal_lahir ?? '-' }}</td>
                <td>{{ $s->alamat }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endforeach
</div>
@endsection