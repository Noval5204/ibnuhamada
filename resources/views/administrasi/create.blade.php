@extends('layouts.app') {{-- Ini akan otomatis mengambil layout utama Anda --}}

@section('title', 'Tambah Data Administrasi')

@section('content')
<div style="padding: 20px; max-width: 700px; margin: 0 auto;">

    {{-- Judul Form --}}
    <h2 style="color: #d4af37; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; font-weight: bold;">
        <i class="fas fa-plus-circle"></i> Tambah Data Administrasi
    </h2>

    {{-- Wadah Form Mengikuti Gaya Kartu Tema Gelap --}}
    <div
        style="background: linear-gradient(135deg, rgba(255, 255, 255, .05), rgba(255, 255, 255, .01)); border: 1px solid rgba(212, 175, 55, .2); padding: 30px; border-radius: 18px; box-shadow: 0 10px 25px rgba(0,0,0,0.3);">

        <form action="{{ route('administrasi.store') }}" method="POST">
            @csrf

            {{-- Input Nama --}}
            <div style="margin-bottom: 20px;">
                <label for="nama" style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600;">Nama
                    Lengkap</label>
                <input type="text" name="nama" id="nama" class="@error('nama') is-invalid @enderror"
                    style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none;"
                    placeholder="Masukkan nama santri..." value="{{ old('nama') }}" required>
                @error('nama')
                <span style="color: #ff4d4d; font-size: 13px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            {{-- Input Kelas --}}
            <div style="margin-bottom: 20px;">
                <label for="kelas"
                    style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600;">Kelas</label>
                <input type="text" name="kelas" id="kelas" class="@error('kelas') is-invalid @enderror"
                    style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none;"
                    placeholder="Contoh: Kelas A / Kelas B" value="{{ old('kelas') }}">
                @error('kelas')
                <span style="color: #ff4d4d; font-size: 13px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            {{-- Input Keperluan / Keterangan --}}
            <div style="margin-bottom: 25px;">
                <label for="keperluan"
                    style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600;">Keperluan
                    Pembayaran</label>
                <textarea name="keperluan" id="keperluan" rows="4" class="@error('keperluan') is-invalid @enderror"
                    style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none; resize: none;"
                    placeholder="Contoh: Pembayaran SPP Bulan Juni" required>{{ old('keperluan') }}</textarea>
                @error('keperluan')
                <span style="color: #ff4d4d; font-size: 13px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div style="display: flex; gap: 12px; justify-content: flex-end;">
                <a href="{{ url('/administrasi') }}"
                    style="background: rgba(255, 255, 255, 0.08); color: #fff; padding: 12px 25px; border-radius: 10px; text-decoration: none; font-weight: bold; font-size: 14px; border: 1px solid rgba(212, 175, 55, .2);">
                    Batal
                </a>
                <button type="submit"
                    style="background: linear-gradient(135deg, #fff2a3, #d4af37); color: #000; padding: 12px 25px; border: none; border-radius: 10px; font-weight: bold; font-size: 14px; cursor: pointer; box-shadow: 0 4px 12px rgba(214,175,55,0.2);">
                    <i class="fas fa-save"></i> Simpan Data
                </button>
            </div>

        </form>
    </div>
</div>
@endsection