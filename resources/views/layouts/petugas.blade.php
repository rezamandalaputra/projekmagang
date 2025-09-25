<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Petugas - Sistem Cuti Pegawai')</title>

    {{-- Base CSS --}}
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    {{-- CSS Khusus untuk Petugas (jika ada, jika tidak, bisa menggunakan atasan.css) --}}
    <link rel="stylesheet" href="{{ asset('css/petugas.css') }}">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    {{-- Flatpickr untuk kalender --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>

<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <a href="{{ route('petugas.dashboard') }}">
                    <img src="{{ asset('img/logopengadilan.png') }}" alt="Logo" class="navbar-logo">
                    <span>Sistem Cuti</span>
                </a>
            </div>

            {{-- [DIPERBAIKI] Menu navigasi untuk Petugas --}}
            <ul class="navbar-nav-center">
                <li>
                    {{-- Link Dashboard --}}
                    <a href="{{ route('petugas.dashboard') }}" class="nav-link {{ 
                            Request::is('petugas/dashboard*') || 
                            Request::is('petugas/profil*') || 
                            Request::is('petugas/ajukan-cuti*') ||  {{-- <-- [TAMBAH] Tambahkan kondisi untuk halaman ajukan cuti --}}
                            Request::is('cuti/*/detail*') ? 'active' : '' 
                        }}">
                        <i class="fa-solid fa-gauge-high"></i> Dashboard
                    </a>
                </li>
                <li>
                    {{-- Link Verifikasi Cuti --}}
                    <a href="{{ route('petugas.verifikasi_index') }}"
                        class="nav-link {{ Request::is('petugas/verifikasi*') ? 'active' : '' }}">
                        <i class="fa-solid fa-list-check"></i> Verifikasi Cuti
                    </a>
                </li>
            </ul>
            <!-- <li>
                    <a href="{{ route('petugas_cuti.ttd.show') }}"
                        class="{{ request()->routeIs('petugas_cuti.ttd.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-signature"></i> Upload TTD
                    </a>
                </li> -->


            <div class="navbar-user">
                {{-- [DIPERBAIKI] Mengambil nama user yang login --}}
                <a href="#" class="user-name-link">
                    <span>Halo, {{ Auth::user()->nama }}</span>
                </a>
                {{-- [DIPERBAIKI] Mengarahkan ke route logout --}}
                <form class="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Logout">
                        <i class="fa-solid fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="main-content">
        @yield('content')
    </main>

    {{-- Untuk script tambahan dari halaman lain --}}
    @stack('scripts')
</body>

</html>