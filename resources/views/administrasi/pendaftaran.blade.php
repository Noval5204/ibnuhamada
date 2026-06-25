@extends('layouts.app')

@section('title', 'Tambah Peserta Didik Baru')

@section('content')
<div style="max-width: 750px; margin: 0 auto; padding: 10px;">

    {{-- Header Form --}}
    <div style="margin-bottom: 25px;">
        <h2 style="color: #d4af37; font-size: 24px; font-weight: bold; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-user-plus"></i> Tambah Peserta Didik Baru
        </h2>
        <p style="color: rgba(255,255,255,0.6); font-size: 13px; margin-top: 4px;">Silakan lengkapi formulir pendaftaran
            santri baru di bawah ini.</p>
    </div>

    {{-- Wadah Form 3D Glassmorphism --}}
    <div
        style="background: linear-gradient(135deg, rgba(255, 255, 255, .04), rgba(255, 255, 255, .01)); border: 1px solid rgba(212, 175, 55, .2); border-bottom: 3px solid rgba(212, 175, 55, .3); padding: 30px; border-radius: 18px; box-shadow: 0 12px 28px rgba(0,0,0,0.4);">

        <form action="{{ route('administrasi.pendaftaran.store') }}" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">

                {{-- Nama Siswa --}}
                <div style="grid-column: span 2; margin-bottom: 5px;">
                    <label
                        style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">Nama
                        Lengkap Siswa</label>
                    <input type="text" name="nama"
                        style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none; font-size: 14px; transition: 0.3s;"
                        placeholder="Masukkan nama lengkap santri..." required>
                </div>

                {{-- NISN --}}
                <div style="grid-column: span 2; margin-bottom: 5px;">
                    <label
                        style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">NISN</label>
                    <input type="text" name="nisn"
                        style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none; font-size: 14px;"
                        placeholder="Masukkan nomor NISN..." required>
                </div>

                {{-- Pilihan Kelas --}}
                <div>
                    <label
                        style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">Kelas</label>
                    <select name="kelas"
                        style="width: 100%; padding: 12px 15px; background: #0b1b14; border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none; font-size: 14px; cursor: pointer;">
                        <option value="KELAS A">Kelas A</option>
                        <option value="KELAS B">Kelas B</option>
                    </select>
                </div>

                {{-- Jenis Kelamin --}}
                <div>
                    <label
                        style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">Jenis
                        Kelamin</label>
                    <select name="jenis_kelamin"
                        style="width: 100%; padding: 12px 15px; background: #0b1b14; border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none; font-size: 14px; cursor: pointer;">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                {{-- Tanggal Lahir --}}
                <div style="grid-column: span 2;">
                    <label
                        style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">Tanggal
                        Lahir</label>
                    <input type="date" name="tanggal_lahir"
                        style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none; font-size: 14px;"
                        required>
                </div>

                {{-- Alamat --}}
                <div style="grid-column: span 2; margin-bottom: 10px;">
                    <label
                        style="display: block; margin-bottom: 8px; color: #d4af37; font-weight: 600; font-size: 14px;">Alamat
                        Rumah</label>
                    <textarea name="alamat" rows="4"
                        style="width: 100%; padding: 12px 15px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(212, 175, 55, .25); border-radius: 10px; color: #fff; outline: none; resize: none; font-size: 14px;"
                        placeholder="Tuliskan alamat lengkap..." required></textarea>
                </div>

            </div>

            {{-- Tombol Aksi Akhir --}}
            <div
                style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 15px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 20px;">
                <a href="{{ route('administrasi.index') }}"
                    style="background: rgba(255, 255, 255, 0.05); color: #fff; padding: 12px 25px; border-radius: 10px; text-decoration: none; font-weight: bold; font-size: 14px; border: 1px solid rgba(212, 175, 55, .15); transition: 0.2s;">
                    Batal
                </a>
                <button type="submit"
                    style="background: linear-gradient(135deg, #fff2a3, #d4af37); color: #000; padding: 12px 25px; border: none; border-radius: 10px; font-weight: bold; font-size: 14px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(214,175,55,0.2);">
                    <i class="fas fa-save"></i> Simpan Data
                </button>
            </div>

        </form>
    </div>
</div>
@endsection