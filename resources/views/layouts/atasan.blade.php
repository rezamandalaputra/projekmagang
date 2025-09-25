<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Atasan - Sistem Cuti Pegawai')</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/atasan.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

</head>

<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <a href="{{ route('atasan.dashboard') }}">
                    <img src="{{ asset('img/logopengadilan.png') }}" alt="Logo" class="navbar-logo">
                    <span>Sistem Cuti</span>
                </a>
            </div>

            <ul class="navbar-nav-center">
                <li>
                    {{-- Link Dashboard --}}
                    <a href="{{ route('atasan.dashboard') }}"
                        class="nav-link {{ Request::is('atasan/dashboard*') || Request::is('atasan/profil*') || Request::is('atasan/riwayat/*') || Request::is('atasan/cuti/*') || Request::is('cuti/*/detail*') ? 'active' : '' }}">
                        <i class="fa-solid fa-gauge-high"></i> Dashboard
                    </a>
                </li>
                <li>
                    {{-- [PERBAIKAN] Menambahkan kondisi untuk halaman 'tinjau' dan 'detail' verifikasi --}}
                    <a href="{{ route('atasan.verifikasi') }}"
                        class="nav-link {{ Request::is('atasan/verifikasi*') || Request::is('atasan/tinjau*') ? 'active' : '' }}">
                        <i class="fa-solid fa-list-check"></i> Verifikasi Cuti
                    </a>
                </li>
                <!-- <li>
                    {{-- Link Upload TTD --}}
                    <a href="{{ route('atasan.ttd.show') }}"
                        class="{{ request()->routeIs('atasan.ttd.show*') ? 'active' : '' }}">
                        <i class="fa-solid fa-signature"></i> Upload TTD
                    </a>
                </li> -->
            </ul>


            <div class="navbar-user">
                <a href="#" class="user-name-link">
                    <span>Halo, {{ Auth::user()->nama }}</span>
                </a>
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
</body>

</html>