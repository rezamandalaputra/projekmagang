<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Cuti Pegawai - Ketua')</title>

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/ketua.css') }}">
</head>

<body class="@yield('body-class')">
    <nav class="navbar navbar-expand-lg">
        <div class="navbar-container container-fluid">
            <!-- Brand -->
            <div class="navbar-brand">
                <a href="{{ route('ketua.dashboard') }}">
                    <img src="{{ asset('img/logopengadilan.png') }}" alt="Logo" class="navbar-logo">
                    <span>Sistem Cuti</span>
                </a>
            </div>

            <!-- Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('ketua.dashboard*') || request()->routeIs('dashboard.detailindex*') ? 'active' : '' }}"
                            href="{{ route('ketua.dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profil*') ? 'active' : '' }}"
                            href="{{ route('profil') }}">
                            <i class="fas fa-user"></i> Profil
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('ketua') || request()->routeIs('detailketua') ? 'active' : '' }}"
                            href="{{ route('ketua') }}">
                            <i class="fas fa-user-tie"></i> Ketua
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('atasan') || request()->routeIs('detailatasan') ? 'active' : '' }}"
                            href="{{ route('atasan') }}">
                            <i class="fas fa-user-shield"></i> Atasan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan*') || request()->routeIs('detaillaporan*') ? 'active' : '' }}"
                            href="{{ route('laporan') }}">
                            <i class="fas fa-file-alt"></i> Laporan Cuti
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('riwayat*') || request()->routeIs('detailriwayat*') ? 'active' : '' }}"
                            href="{{ route('riwayat') }}">
                            <i class="fas fa-history"></i> Riwayat
                        </a>
                    </li>
                </ul>

                <!-- Menu kanan -->
                <ul class="navbar-nav">
                    <li class="navbar-user d-flex align-items-center">
                        <span class="user-name me-2">
                            Halo, {{ Auth::user()->nama ?? Auth::user()->name ?? 'Ketua' }}
                        </span>
                        <form class="logout-form m-0 p-0" action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-link text-danger p-0">
                                <i class="fas fa-sign-out-alt fa-lg"></i>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="main-content container py-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')
</body>

</html>