@extends('layouts.app')
@section('title', 'Data Pembayaran SPP')

@section('content')
<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(212, 175, 55, 0.1);
        border-radius: 24px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        color: #f8f3e6;
    }

    .btn-action {
        background: linear-gradient(135deg, #fff2a3, #d4af37);
        color: #000;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.3s;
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

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
        color: #f8f3e6;
    }

    th {
        color: #d4af37;
        font-size: 0.85rem;
        text-transform: uppercase;
        padding: 15px;
        text-align: center;
    }

    td {
        padding: 16px;
        text-align: center;
        background: rgba(255, 255, 255, 0.02);
    }

    tr:hover td {
        background: rgba(255, 255, 255, 0.06);
        transition: 0.2s;
    }
</style>

<div style="padding: 20px;">
    <div style="margin-bottom: 30px;">
        <h2 style="color: #d4af37; font-size: 28px; font-weight: 700;">💳 Data Pembayaran SPP</h2>
        <p style="color: rgba(255,255,255,0.6);">Kelola riwayat transaksi pembayaran SPP santri.</p>
    </div>

    <div class="glass-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h4 style="color: #d4af37; font-size: 1.25rem;">📋 Daftar Transaksi</h4>
            <a href="{{ url('/administrasi/spp/create') }}" class="btn-action">+ Tambah Pembayaran</a>
        </div>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Tgl Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayaran as $item)
                    <tr>
                        <td style="border-radius: 12px 0 0 12px;">{{ $loop->iteration }}</td>
                        <td>{{ $item->siswa->nama ?? 'Tidak Ditemukan' }}</td>
                        <td>{{ $item->bulan }}</td>
                        <td>{{ $item->tahun }}</td>
                        <td style="font-weight: 600;">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        <td>
                            <span class="{{ $item->status == 'Lunas' ? 'badge-lunas' : 'badge-belum' }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td style="border-radius: 0 12px 12px 0;">{{ $item->tanggal_bayar }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding: 30px; color: rgba(255,255,255,0.4);">Belum ada data pembayaran.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection