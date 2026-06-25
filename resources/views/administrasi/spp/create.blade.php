@extends('layouts.app')
@section('title', 'Tambah Pembayaran')

@section('content')
<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        border-radius: 28px;
        transition: transform 0.3s ease;
    }

    .custom-select,
    .custom-input {
        border: 2px solid #e2e8f0 !important;
        border-radius: 16px !important;
        padding: 15px !important;
        transition: all 0.3s ease;
    }

    .custom-select:focus,
    .custom-input:focus {
        border-color: #10b981 !important;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        outline: none;
    }

    .btn-save {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 18px;
        border-radius: 16px;
        font-weight: 700;
        border: none;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(5, 150, 105, 0.3);
    }
</style>

<div class="container" style="padding-top: 60px; padding-bottom: 60px;">
    <div class="glass-card" style="max-width: 550px; margin: 0 auto; padding: 45px;">

        <div style="text-align: center; margin-bottom: 40px;">
            <div style="font-size: 3rem; margin-bottom: 10px;">💳</div>
            <h2 style="color: #064e3b; font-weight: 800; letter-spacing: -0.5px;">Data Pembayaran</h2>
            <div style="width: 50px; height: 4px; background: #10b981; margin: 15px auto; border-radius: 2px;"></div>
        </div>

        <form action="{{ url('/administrasi/spp/store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 25px;">
                <label
                    style="font-weight: 600; color: #4b5563; margin-left: 5px; margin-bottom: 10px; display: block;">Pilih
                    Siswa</label>
                <select name="siswa_id" class="custom-select" style="width: 100%;" required>
                    <option value="" disabled selected>Cari nama siswa...</option>
                    @foreach($siswa as $s)
                    <option value="{{ $s->id }}">{{ $s->nama_siswa }} | Kelas {{ $s->kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 35px;">
                <label
                    style="font-weight: 600; color: #4b5563; margin-left: 5px; margin-bottom: 10px; display: block;">Periode
                    Pembayaran</label>
                <input type="text" name="bulan" value="{{ date('F Y') }}" readonly class="custom-input"
                    style="width: 100%; background: #f8fafc; color: #64748b; cursor: not-allowed;">
            </div>

            <button type="submit" class="btn-save" style="width: 100%;">
                Konfirmasi Pembayaran
            </button>
        </form>
    </div>
</div>
@endsection