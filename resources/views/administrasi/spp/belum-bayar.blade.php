@extends('layouts.app')
@section('title', 'SPP Belum Bayar')

@section('content')
<div class="container">
    <h2 style="color:#ef4444; margin-bottom:25px;">📌 Belum Bayar SPP - {{ date('F Y') }}</h2>

    @foreach($belumBayar as $kelas => $siswaKelas)
    <h3 style="margin:25px 0 15px; color:#166534;">Kelas {{ $kelas }}</h3>
    <table style="width:100%; border-collapse:collapse; margin-bottom:30px; background:white;">
        <thead>
            <tr style="background:#166534; color:white;">
                <th style="padding:15px; text-align:left;">Nama Siswa</th>
                <th style="padding:15px; text-align:center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($siswaKelas as $siswa)
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:15px;">{{ $siswa->nama_siswa }}</td>
                <td style="padding:15px; text-align:center;">
                    <a href="{{ url('/administrasi/spp/create') }}" style="color:#10b981; font-weight:bold;">Bayar
                        Sekarang →</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endforeach
</div>
@endsection