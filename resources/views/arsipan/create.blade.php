@extends('layouts.app')
@section('title', 'Upload Arsipan')

@section('content')
<style>
    .glass-form {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(10px);
    }

    input {
        background: rgba(0, 0, 0, 0.2) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #fff !important;
        width: 100%;
        padding: 15px;
        border-radius: 12px;
    }

    .btn-save {
        background: linear-gradient(135deg, #d4af37, #997d26);
        color: #000;
        padding: 14px 40px;
        border: none;
        border-radius: 12px;
        font-weight: 800;
        cursor: pointer;
    }
</style>

<div style="padding: 20px; max-width: 600px; margin: 0 auto; color: #f8f3e6;">
    <h2 style="color: #d4af37; text-align: center; margin-bottom: 30px;">📤 Upload Arsip LKS</h2>
    <div class="glass-form">
        <form action="{{ route('arsipan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom: 25px;">
                <label style="color: #d4af37;">Nama File</label>
                <input type="text" name="nama_file" required>
            </div>
            <div style="margin-bottom: 25px;">
                <label style="color: #d4af37;">Kelas</label>
                <input type="text" name="kelas" required>
            </div>
            <div style="margin-bottom: 30px;">
                <label style="color: #d4af37;">Pilih File</label>
                <input type="file" name="file" required>
            </div>
            <div style="display: flex; gap: 15px; justify-content: flex-end;">
                <a href="{{ route('arsipan.index') }}" style="color: #fff; padding: 14px;">Batal</a>
                <button type="submit" class="btn-save">Upload Dokumen</button>
            </div>
        </form>
    </div>
</div>
@endsection