
<header class="navbar admin-navbar">
    <a href="{{ route('admin.dashboard') }}" class="logo">
        FRAMEO <span style="color: #ff7300;">ADMIN</span>
    </a>

    <div style="display: flex; align-items: center; gap: 15px;">
        <span style="color: #e2d5c8; font-size: 13px;">
            Administrator
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                style="background: #ff7300; color: white; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer;">
                Logout
            </button>
        </form>
    </div>
</header>
