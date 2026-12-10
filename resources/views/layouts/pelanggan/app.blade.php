
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FRAMEO - Self Photo Studio')</title>

    @include('layouts.admin.css')
</head>

<body>

    <!-- Navbar Pelanggan -->
    <header class="navbar">
        <a href="{{ route('home') }}" class="logo">FRAMEO</a>

        <nav class="nav-links">
            <a href="{{ route('home') }}"
                class="{{ request()->routeIs('home') ? 'active' : '' }}">
                Beranda
            </a>

            <a href="{{ route('paket.index') }}"
                class="{{ request()->routeIs('paket.*') ? 'active' : '' }}">
                Paket Foto
            </a>

            <a href="{{ route('reservasi') }}"
                class="{{ request()->routeIs('reservasi*') ? 'active' : '' }}">
                Reservasi
            </a>

            <a href="{{ route('status') }}"
                class="{{ request()->routeIs('status') ? 'active' : '' }}">
                Status
            </a>
        </nav>
    </header>

    <main class="container">
        @yield('content')
    </main>

    @include('layouts.admin.js')

</body>
</html>
