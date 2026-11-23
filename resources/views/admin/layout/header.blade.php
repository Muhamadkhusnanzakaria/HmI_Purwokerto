<header class="admin-header">
    <div class="header-left">
        <button type="button" class="sidebar-toggle" id="sidebarToggle"
                aria-label="Buka atau tutup navigasi">
            ☰
        </button>

        <div>
            <div class="header-eyebrow">ADMINISTRATION PANEL</div>
            <h1>@yield('page-heading', 'Dashboard')</h1>
        </div>
    </div>

    <div class="header-right">
        <div class="admin-user-info">
            <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
            <span>Administrator</span>
        </div>

        <div class="admin-avatar">
            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
        </div>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">Keluar ↗</button>
        </form>
    </div>
</header>
