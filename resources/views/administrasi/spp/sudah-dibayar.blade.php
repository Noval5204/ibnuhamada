@extends('layouts.app')
@section('title', 'Sudah Bayar')

@section('content')
<div class="container">
    <h2 style="color: #10b981;">✅ Daftar Sudah Bayar - {{ date('F Y') }}</h2>
    <table style="width: 100%; border-collapse: collapse; background: white;">
        <thead>
            <tr style="background: #166534; color: white;">
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Tanggal Bayar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pembayaran as $item)
            <tr>
                <td style="padding:15px; text-align:center;">{{ $loop->iteration }}</td>
                <td style="padding:15px;">{{ $item->siswa->nama_siswa ?? '-' }}</td>
                <td style="padding:15px; text-align:center;">{{ $item->siswa->kelas ?? '-' }}</td>
                <td style="padding:15px; text-align:center;">{{ $item->tanggal_bayar }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center; padding:20px;">Belum ada data.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection