@extends('layouts.app')
@section('title', 'Edit Data')

@section('content')
<div style="max-width: 700px; margin: 20px auto; padding: 20px; color: white;">
    <h2 class="text-warning mb-4">Edit Data Siswa</h2>
    <div style="background: rgba(255,255,255,0.05); padding: 30px; border-radius: 15px; border: 1px solid #d4af37;">
        <form action="{{ route('peserta-didik.update', $siswa->id) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_siswa" class="form-control" value="{{ $siswa->nama_siswa }}" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>NISN</label>
                    <input type="text" name="nisn" class="form-control" value="{{ $siswa->nisn }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Kelas</label>
                    <select name="kelas" class="form-control">
                        <option value="KELAS A" {{ $siswa->kelas == 'KELAS A' ? 'selected' : '' }}>KELAS A</option>
                        <option value="KELAS B" {{ $siswa->kelas == 'KELAS B' ? 'selected' : '' }}>KELAS B</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control">{{ $siswa->alamat }}</textarea>
            </div>

            <div class="text-end">
                <a href="{{ route('peserta-didik.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection