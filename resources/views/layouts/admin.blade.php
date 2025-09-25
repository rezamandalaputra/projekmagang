<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Sistem Cuti Pegawai')</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <a href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('img/logopengadilan.png') }}" alt="Logo" class="navbar-logo">
                    <span>Sistem Cuti</span>
                </a>
            </div>

            <ul class="navbar-nav">
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}">
                        <i class="fa-solid fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.profil.show') }}"
                        class="{{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-user"></i> Profil
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.kelola.user') }}"
                        class="{{ request()->routeIs('admin.kelola.user*') || request()->routeIs('admin.user.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users-cog"></i> Kelola User
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.laporan.cuti') }}"
                        class="{{ request()->routeIs('admin.laporan.cuti*') ? 'active' : '' }}">
                        <i class="fa-solid fa-folder-open"></i> Laporan Cuti
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.riwayat.cuti') }}"
                        class="{{ request()->routeIs('admin.riwayat.cuti*') ? 'active' : '' }}">
                        <i class="fa-solid fa-history"></i> Riwayat Cuti
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.hirarki.show') }}"
                        class="{{ request()->routeIs('admin.hirarki.show') ? 'active' : '' }}">
                        <i class="fa-solid fa-edit"></i> Kelola Hirarki
                    </a>
                </li>

                {{-- [BARU] Menu untuk melihat daftar hirarki --}}
                <li>
                    <a href="{{ route('admin.hirarki.list') }}"
                        class="{{ request()->routeIs('admin.hirarki.list') ? 'active' : '' }}">
                        <i class="fa-solid fa-eye"></i> Lihat Hirarki
                    </a>
                </li>


            </ul>

            <div class="navbar-user">
                <span class="user-name">Halo, {{ Auth::guard('admin')->user()->nama ?? 'Admin' }}</span>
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

    @stack('scripts')
</body>

</html>