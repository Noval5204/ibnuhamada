@extends('layouts.app')

@section('title', 'Data Peserta Didik')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4 text-warning">📋 Data Peserta Didik</h2>

    @if(session('success'))
    <div class="alert alert-success fw-bold mb-4">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle shadow-sm">
            <thead class="table-primary">
                <tr>
                    <th>Nama Siswa</th>
                    <th class="text-center">Kelas</th>
                    <th class="text-center">Jenis Kelamin</th>
                    <th class="text-center">Tanggal Lahir</th>
                    <th>Alamat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Loop grup kelas --}}
                @forelse($siswa as $namaKelas => $daftarSiswa)
                {{-- Header Kelas --}}
                <tr class="table-dark">
                    <td colspan="6" class="fw-bold text-warning">{{ $namaKelas }}</td>
                </tr>

                {{-- Loop data siswa per kelas --}}
                @foreach($daftarSiswa as $item)
                <tr>
                    <td class="fw-bold">{{ $item->nama_siswa }}</td>
                    <td class="text-center">{{ $item->kelas }}</td>
                    <td class="text-center">{{ $item->jenis_kelamin ?? '-' }}</td>
                    <td class="text-center">
                        {{ $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') : '-' }}
                    </td>
                    <td>{{ $item->alamat ?? '-' }}</td>
                    <td class="text-center">
                        <a href="{{ route('peserta-didik.edit', $item->id) }}"
                            class="btn btn-warning btn-sm rounded-pill px-3">Edit</a>
                        <form action="{{ route('peserta-didik.destroy', $item->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3"
                                onclick="return confirm('Yakin hapus {{ $item->nama_siswa }}?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">Belum ada data peserta didik yang terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection