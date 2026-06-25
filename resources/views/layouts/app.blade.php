<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TPQ Al-Itisham Ibnu Hamada')</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --gold: #d4af37;
            --dark: #0b1b14;
            --cream: #f8f3e6;
            --stroke: rgba(212, 175, 55, .25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            background: linear-gradient(135deg, #04120d, #0b1b14);
            color: var(--cream);
            min-height: 100vh;
        }

        .layout {
            display: flex;
        }

        .sidebar {
            width: 270px;
            min-height: 100vh;
            background: rgba(255, 255, 255, .03);
            border-right: 1px solid var(--stroke);
            padding: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--gold);
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            margin-bottom: 8px;
            border-radius: 10px;
            text-decoration: none;
            color: var(--cream);
            transition: .3s;
        }

        .nav a:hover,
        .nav a.active {
            background: rgba(212, 175, 55, .15);
            border-left: 4px solid var(--gold);
        }

        .main {
            flex: 1;
            padding: 25px;
        }

        .submenu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
            margin-bottom: 20px;
        }

        .menu-card {
            display: block;
            padding: 18px;
            border-radius: 14px;
            background: rgba(255, 255, 255, .04);
            border: 1px solid rgba(212, 175, 55, .2);
            color: var(--cream);
            text-decoration: none;
            transition: .3s;
        }

        .menu-card:hover {
            transform: translateY(-4px);
            border-color: var(--gold);
            background: rgba(212, 175, 55, .05);
        }

        .menu-card i {
            display: block;
            font-size: 28px;
            color: var(--gold);
            margin-bottom: 10px;
        }

        .content {
            padding: 20px;
            border-radius: 14px;
            background: rgba(0, 0, 0, .2);
        }

        .logout-btn {
            background: none;
            border: none;
            color: #ff4d4d;
            cursor: pointer;
            display: flex;
            gap: 10px;
            align-items: center;
            padding: 12px;
            font-size: 1rem;
            width: 100%;
            text-align: left;
        }
    </style>
</head>

<body>
    <div class="layout">
        {{-- SIDEBAR --}}
        <div class="sidebar">
            <div class="brand">
                <i class="fas fa-mosque"></i> Al-Itisham
            </div>

            <div class="nav">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}"><i
                        class="fas fa-house"></i> Home</a>
                <a href="{{ route('berita.index') }}" class="{{ request()->routeIs('berita.*') ? 'active' : '' }}"><i
                        class="fas fa-newspaper"></i> Berita</a>
                <a href="{{ route('arsipan.index') }}" class="{{ request()->routeIs('arsipan.*') ? 'active' : '' }}"><i
                        class="fas fa-folder-open"></i> Kurikulum</a>
                <a href="{{ route('foto-video.index') }}"
                    class="{{ request()->routeIs('foto-video.*') ? 'active' : '' }}"><i class="fas fa-images"></i> Foto
                    & Video</a>
                <a href="{{ route('pengumuman.index') }}"
                    class="{{ request()->routeIs('pengumuman.*') ? 'active' : '' }}"><i class="fas fa-bullhorn"></i>
                    Pengumuman</a>
                <a href="{{ route('layanan.index') }}" class="{{ request()->routeIs('layanan.*') ? 'active' : '' }}"><i
                        class="fas fa-hand-holding-heart"></i> Layanan</a>
                <a href="{{ route('ai.index') }}" class="{{ request()->routeIs('ai.*') ? 'active' : '' }}"><i
                        class="fas fa-robot"></i> AI Islamic</a>

                @auth
                <hr style="margin:15px 0; border:0; border-top:1px solid rgba(255,255,255,.1);">
                <a href="{{ route('administrasi.index') }}"
                    class="{{ request()->routeIs('administrasi.*') ? 'active' : '' }}"><i class="fas fa-users-gear"></i>
                    Administrasi</a>
                <a href="{{ route('peserta-didik.index') }}"
                    class="{{ request()->routeIs('peserta-didik.*') ? 'active' : '' }}"><i
                        class="fas fa-user-graduate"></i> Siswa</a>
                <a href="{{ route('absensi.index') }}" class="{{ request()->routeIs('absensi.*') ? 'active' : '' }}"><i
                        class="fas fa-calendar-check"></i> Absensi</a>
                <a href="{{ route('pengaturan.index') }}"
                    class="{{ request()->routeIs('pengaturan.*') ? 'active' : '' }}"><i class="fas fa-gear"></i>
                    Pengaturan</a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn"><i class="fas fa-right-from-bracket"></i> Logout</button>
                </form>
                @endauth

                @guest
                <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}"><i
                        class="fas fa-right-to-bracket"></i> Login</a>
                @endguest
            </div>
        </div>

        {{-- MAIN --}}
        <div class="main">
            @php $segment = request()->segment(1); @endphp

            @if($segment)
            <div class="submenu-grid">
                @switch($segment)
                @case('berita')
                <a href="{{ route('berita.index') }}" class="menu-card"><i class="fas fa-newspaper"></i>
                    <h3>Daftar Berita</h3>
                </a>
                @auth <a href="{{ route('berita.create') }}" class="menu-card"><i class="fas fa-plus-circle"></i>
                    <h3>Tambah Berita</h3>
                </a> @endauth
                @break
                @case('arsipan')
                <a href="{{ route('arsipan.index') }}" class="menu-card"><i class="fas fa-folder"></i>
                    <h3>Arsip Kurikulum</h3>
                </a>
                <a href="{{ route('arsipan.kelasA') }}" class="menu-card"><i class="fas fa-users"></i>
                    <h3>Kelas A</h3>
                </a>
                <a href="{{ route('arsipan.kelasB') }}" class="menu-card"><i class="fas fa-users"></i>
                    <h3>Kelas B</h3>
                </a>
                @auth <a href="{{ route('arsipan.create') }}" class="menu-card"><i class="fas fa-file-circle-plus"></i>
                    <h3>Tambah Arsip</h3>
                </a> @endauth
                @break
                @case('administrasi')
                <a href="{{ route('administrasi.index') }}" class="menu-card"><i class="fas fa-chart-line"></i>
                    <h3>Dashboard</h3>
                </a>
                <a href="{{ route('administrasi.pendaftaran') }}" class="menu-card"><i class="fas fa-user-plus"></i>
                    <h3>Pendaftaran</h3>
                </a>
                <a href="{{ route('peserta-didik.index') }}" class="menu-card"><i class="fas fa-user-graduate"></i>
                    <h3>Data Siswa</h3>
                </a>
                @break
                @endswitch
            </div>
            @endif

            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>
</body>

</html>