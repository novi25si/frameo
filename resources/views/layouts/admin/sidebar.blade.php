
<aside class="admin-sidebar">

    <div class="sidebar-title">
        MENU ADMIN
    </div>

    <a href="{{ route('admin.dashboard') }}"
        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <span>🏠</span>
        Dashboard
    </a>

    <a href="{{ route('admin.reservasi') }}"
        class="{{ request()->routeIs('admin.reservasi*') ? 'active' : '' }}">
        <span>📋</span>
        Data Reservasi
    </a>

    <a href="{{ route('admin.paket.index') }}"
        class="{{ request()->routeIs('admin.paket.*') ? 'active' : '' }}">
        <span>📸</span>
        Kelola Paket
    </a>

    <div class="sidebar-logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">
                🚪 Logout
            </button>
        </form>
    </div>

</aside>
