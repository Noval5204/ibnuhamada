@extends('layouts.app')
@section('title', 'Dashboard Administrasi')

@section('content')
<style>
    .dashboard-container {
        padding: 20px;
        color: #f8f3e6;
        font-family: 'Segoe UI', sans-serif;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(212, 175, 55, 0.15);
        border-radius: 20px;
        padding: 25px;
        transition: 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: #d4af37;
    }

    .table-container {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(212, 175, 55, 0.1);
        border-radius: 24px;
        padding: 30px;
    }

    .btn-add {
        background: #d4af37;
        color: #000;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .badge-lunas {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
        padding: 5px 12px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: bold;
    }

    .badge-belum {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
        padding: 5px 12px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: bold;
    }
</style>

<div class="dashboard-container">
    {{-- Header --}}
    <div style="margin-bottom: 30px;">
        <h2 style="color: #d4af37; font-size: 28px; font-weight: 700;">📊 Dashboard Administrasi</h2>
        <p style="color: rgba(255,255,255,0.6);">Kelola data santri dan pantau arus keuangan yayasan.</p>
    </div>

    {{-- Statistik Dinamis --}}
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div class="stat-card">
            <div style="color: rgba(255,255,255,0.5); font-size: 0.8rem; text-transform: uppercase;">Total Santri</div>
            <div style="color: #fff; font-size: 1.8rem; font-weight: 800;">{{ $totalSantri }} <span
                    style="font-size: 0.9rem;">Anak</span></div>
        </div>
        <div class="stat-card">
            <div style="color: rgba(255,255,255,0.5); font-size: 0.8rem; text-transform: uppercase;">SPP Terkumpul</div>
            <div style="color: #d4af37; font-size: 1.8rem; font-weight: 800;">Rp
                {{ number_format($sppTerkumpul, 0, ',', '.') }}
            </div>
        </div>
        <div class="stat-card">
            <div style="color: rgba(255,255,255,0.5); font-size: 0.8rem; text-transform: uppercase;">Belum Lunas</div>
            <div style="color: #ff4d4d; font-size: 1.8rem; font-weight: 800;">{{ $belumLunas }} <span
                    style="font-size: 0.9rem;">Santri</span></div>
        </div>
    </div>

    {{-- Tabel Utama --}}
    <div class="table-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h4 style="color: #d4af37; font-size: 1.25rem;">📋 Data Administrasi</h4>
            <a href="{{ url('/administrasi/create') }}" class="btn-add">+ Tambah Data</a>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px;">
                <thead>
                    <tr style="color: #d4af37; font-size: 0.85rem; text-transform: uppercase;">
                        <th style="padding: 15px; text-align: left;">Nama Siswa</th>
                        <th style="padding: 15px; text-align: center;">Kelas</th>
                        <th style="padding: 15px; text-align: center;">Status</th>
                        <th style="padding: 15px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($administrasi as $item)
                    <tr style="background: rgba(255,255,255,0.02);">
                        <td style="padding: 16px; border-radius: 12px 0 0 12px;">{{ $item->nama }}</td>
                        <td style="padding: 16px; text-align: center;">{{ $item->kelas }}</td>
                        <td style="padding: 16px; text-align: center;">
                            <span
                                class="{{ $item->status == 'Lunas' ? 'badge-lunas' : 'badge-belum' }}">{{ $item->status }}</span>
                        </td>
                        <td style="padding: 16px; text-align: center; border-radius: 0 12px 12px 0;">
                            <a href="#" style="color: #d4af37; text-decoration: none; margin-right: 10px;">Detail</a>
                            <form action="{{ route('administrasi.destroy', $item->id) }}" method="POST"
                                style="display:inline;" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    style="background:none; border:none; color:#ff4d4d; cursor:pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 30px; color: #666;">Data kosong.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection