@extends('layouts.app')

@section('title', 'Identitas Pengurus Yayasan')

@section('content')

<style>
    :root {
        --gold: #d4af37;
        --gold-soft: #f1d777;
        --dark: #08120d;
        --card: rgba(255, 255, 255, .04);
    }

    .page-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .page-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--gold);
        margin-bottom: 10px;
    }

    .page-subtitle {
        color: rgba(255, 255, 255, .65);
        max-width: 700px;
        margin: auto;
    }

    .top-action {
        text-align: center;
        margin-bottom: 35px;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 26px;
        border-radius: 14px;
        text-decoration: none;
        color: #000;
        font-weight: 700;
        background: linear-gradient(135deg, #fff3af, var(--gold));
        box-shadow: 0 10px 25px rgba(212, 175, 55, .25);
    }

    .identity-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 28px;
    }

    .id-card {
        position: relative;
        overflow: hidden;
        background: var(--card);
        border: 1px solid rgba(212, 175, 55, .15);
        border-radius: 28px;
        padding: 30px;
        text-align: center;
        backdrop-filter: blur(18px);
        transition: .35s;
        box-shadow:
            0 15px 35px rgba(0, 0, 0, .35),
            inset 0 1px 0 rgba(255, 255, 255, .05);
    }

    .id-card:hover {
        transform: translateY(-8px);
        border-color: rgba(212, 175, 55, .45);
    }

    .id-card::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle,
                rgba(212, 175, 55, .18),
                transparent 70%);
    }

    .avatar-img {
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid var(--gold);
        margin-bottom: 18px;
        box-shadow: 0 0 30px rgba(212, 175, 55, .25);
    }

    .avatar-placeholder {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        margin: auto;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg,
                var(--gold),
                #8d6d11);
        color: #000;
        font-size: 45px;
        font-weight: bold;
    }

    .name {
        color: var(--gold);
        font-size: 1.45rem;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .role {
        color: rgba(255, 255, 255, .65);
        margin-bottom: 20px;
    }

    .info-box {
        text-align: left;
        background: rgba(255, 255, 255, .03);
        border-radius: 16px;
        padding: 15px;
        margin-bottom: 15px;
    }

    .info-item {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        margin-bottom: 10px;
        color: #f5f5f5;
        font-size: 14px;
    }

    .info-item:last-child {
        margin-bottom: 0;
    }

    .info-item i {
        color: var(--gold);
        width: 20px;
    }

    .bio {
        margin-top: 15px;
        color: #ddd;
        font-size: 14px;
        line-height: 1.7;
    }

    .btn-delete {
        width: 100%;
        margin-top: 20px;
        border: none;
        padding: 12px;
        border-radius: 12px;
        background: #dc2626;
        color: white;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-delete:hover {
        opacity: .9;
    }

    .empty-state {
        grid-column: 1/-1;
        text-align: center;
        padding: 80px 20px;
        border-radius: 25px;
        border: 1px dashed rgba(212, 175, 55, .2);
    }

    .empty-state i {
        font-size: 60px;
        color: var(--gold);
        margin-bottom: 20px;
    }

    .empty-state h3 {
        color: var(--gold);
        margin-bottom: 10px;
    }

    .empty-state p {
        color: rgba(255, 255, 255, .6);
    }

    @media(max-width:768px) {

        .page-title {
            font-size: 1.8rem;
        }

        .id-card {
            padding: 25px;
        }
    }
</style>

<div class="container">

    ```
    <div class="page-header">
        <h1 class="page-title">
            👨‍🏫 Data Pengurus & Tenaga Pengajar
        </h1>

        <p class="page-subtitle">
            Informasi lengkap pengurus, guru, dan tenaga pendidik
            Yayasan Al-Itisham Ibnu Hamada.
        </p>
    </div>

    @auth
    <div class="top-action">
        <a href="{{ route('layanan.create') }}" class="btn-add">
            <i class="fas fa-plus-circle"></i>
            Tambah Pengurus
        </a>
    </div>
    @endauth

    <div class="identity-grid">

        @forelse($layanans as $layanan)

        <div class="id-card">

            @if($layanan->avatar)

            <img src="{{ asset('storage/'.$layanan->avatar) }}" alt="{{ $layanan->nama }}" class="avatar-img">

            @else

            <div class="avatar-placeholder">
                <i class="fas fa-user"></i>
            </div>

            @endif

            <h3 class="name">
                {{ $layanan->nama }}
            </h3>

            <div class="role">
                {{ $layanan->jabatan }}
            </div>

            <div class="info-box">

                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <span>{{ $layanan->nomor_hp }}</span>
                </div>

                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <span>{{ $layanan->email }}</span>
                </div>

            </div>

            <div class="bio">
                {{ $layanan->profil_singkat }}
            </div>

            @auth
            <form action="{{ route('layanan.destroy',$layanan->id) }}" method="POST"
                onsubmit="return confirm('Hapus data pengurus ini?')">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn-delete">
                    <i class="fas fa-trash"></i>
                    Hapus Pengurus
                </button>

            </form>
            @endauth

        </div>

        @empty

        <div class="empty-state">

            <i class="fas fa-users"></i>

            <h3>Belum Ada Data Pengurus</h3>

            <p>
                Silakan tambahkan pengurus pertama menggunakan tombol
                "Tambah Pengurus".
            </p>

        </div>

        @endforelse

    </div>
    ```

</div>

@endsection