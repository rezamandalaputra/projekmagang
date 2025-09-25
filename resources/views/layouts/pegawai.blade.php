<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Cuti Pegawai')</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pegawai.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <a href="{{ route('pegawai.dashboard') }}">
                    <img src="{{ asset('img/logopengadilan.png') }}" alt="Logo" class="navbar-logo">
                    <span>Sistem Cuti</span>
                </a>
            </div>

            {{-- Pegawai tidak memiliki menu navigasi tambahan --}}

            <div class="navbar-user">
                <a href="{{ route('pegawai.dashboard') }}" class="user-name-link">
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