<aside class="admin-sidebar" id="adminSidebar">
    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
        <div class="admin-brand-logo">H</div>
        <div class="admin-brand-text">
            <strong>HMI PURWOKERTO</strong>
            <span>ADMIN PORTAL</span>
        </div>
    </a>

    {{-- MENU UTAMA --}}
    <div class="sidebar-label">MENU UTAMA</div>

    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}"
            class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="sidebar-icon">▦</span>
            <span>Dashboard</span>
        </a>
    </nav>

    {{-- PENGELOLAAN KONTEN --}}
    <div class="sidebar-label">PENGELOLAAN KONTEN</div>

    <nav class="sidebar-nav">
        <a href="{{ route('admin.berita.index') }}"
            class="sidebar-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
            <span class="sidebar-icon">▤</span>
            <span>Berita & Artikel</span>
            <span class="menu-badge">CMS</span>
        </a>

        <a href="{{ route('admin.kategori.index') }}"
            class="sidebar-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
            <span class="sidebar-icon">▧</span>
            <span>Kategori Berita</span>
        </a>

        {{-- AGENDA KEGIATAN --}}
        @php
        $agendaRoutePrefix = request()->routeIs('admin.commissariate.*')
        ? 'admin.commissariate.agenda.'
        : 'admin.agenda.';
        @endphp

        <a href="{{ route($agendaRoutePrefix . 'index') }}"
            class="sidebar-link {{ request()->routeIs('admin.agenda.*', 'admin.commissariate.agenda.*') ? 'active' : '' }}">
            <span class="sidebar-icon">▦</span>
            <span>Agenda Kegiatan</span>
        </a>

        {{-- GALERI DOKUMENTASI --}}
        @php
        $galleryRoutePrefix = request()->routeIs('admin.commissariates.*')
        ? 'admin.commissariates.galeri.'
        : 'admin.galeri.';
        @endphp

        <a href="{{ route($galleryRoutePrefix . 'index') }}"
            class="sidebar-link {{ request()->routeIs('admin.galeri.*', 'admin.commissariates.galeri.*') ? 'active' : '' }}">
            <span class="sidebar-icon">▧</span>
            <span>Galeri Dokumentasi</span>
        </a>
    </nav>

    {{-- MANAJEMEN ORGANISASI --}}
    <div class="sidebar-label">MANAJEMEN ORGANISASI</div>

    <nav class="sidebar-nav">
        <a href="{{ route('admin.kepengurusan.periode.index') }}"
            class="sidebar-link {{ request()->routeIs('admin.kepengurusan.periode.*') ? 'active' : '' }}">
            <span class="sidebar-icon">♙</span>
            <span>Struktur Kepengurusan</span>
        </a>

        <a href="{{ route('admin.kepengurusan.pengurus.index') }}"
            class="sidebar-link {{ request()->routeIs('admin.kepengurusan.pengurus.*') ? 'active' : '' }}">
            <span class="sidebar-icon">♙</span>
            <span>Anggota Pengurus</span>
        </a>

        <a href="{{ route('admin.kepengurusan.departemen.index') }}"
            class="sidebar-link {{ request()->routeIs('admin.kepengurusan.departemen.*') ? 'active' : '' }}">
            <span class="sidebar-icon">▤</span>
            <span>Departemen</span>
        </a>

        <a href="{{ route('admin.commissariates.index') }}"
            class="sidebar-link {{ request()->routeIs('admin.commissariates.*') ? 'active' : '' }}">
            <span class="sidebar-icon">♧</span>
            <span>Manajemen Komisariat</span>
        </a>
        {{--manajemen kahmi alumni--}}

        @if(auth()->user()->roles()->where('roles.code', 'super_admin')
        ->wherePivot('status', 'active')
        ->wherePivotNull('revoked_at')
        ->exists())
        {{-- Menu Manajemen Alumni KAHMI di sini --}}
        @endif

        <a href="{{ route('admin.kahmi.alumni.index') }}"
            class="sidebar-link {{ request()->routeIs('admin.kahmi.alumni.*') ? 'active' : '' }}">
            <span class="sidebar-icon">♙</span>
            {{-- Pertahankan ikon yang sudah digunakan di sidebar --}}

            <span>Manajemen Alumni KAHMI</span>
        </a>

    </nav>

    {{-- LAYANAN & ADMINISTRASI --}}
    <div class="sidebar-label">LAYANAN & ADMINISTRASI</div>

    <nav class="sidebar-nav">
        <a href="{{ route('admin.pendaftaran-kader.index') }}"
            class="sidebar-link {{ request()->routeIs('admin.pendaftaran-kader.*') ? 'active' : '' }}">
            <span class="sidebar-icon">♙</span>
            <span>Pendaftaran Kader</span>
        </a>

        <a href="{{ route('admin.pesan-kontak.index') }}"
            class="sidebar-link {{ request()->routeIs('admin.pesan-kontak.*') ? 'active' : '' }}">
            <span class="sidebar-icon">✉</span>
            <span>Pesan Kontak</span>
        </a>

        <a href="{{ route('admin.users.index') }}"
            class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span class="sidebar-icon">♙</span>
            <span>Manajemen Pengguna</span>
        </a>

        <a href="{{ route('admin.commissariate-assignments.index') }}"
            class="sidebar-link {{ request()->routeIs('admin.commissariate-assignments.*') ? 'active' : '' }}">
            <span class="sidebar-icon">♧</span>
            <span>Penugasan Komisariat</span>
        </a>

        <a href="#" class="sidebar-link">
            <span class="sidebar-icon">⌂</span>
            <span>Profil Organisasi</span>
        </a>

        <a href="#" class="sidebar-link">
            <span class="sidebar-icon">⚙</span>
            <span>Pengaturan Website</span>
        </a>

        <a href="#" class="sidebar-link">
            <span class="sidebar-icon">◷</span>
            <span>Log Aktivitas</span>
        </a>
    </nav>

    <a href="{{ url('/') }}" class="sidebar-link" target="_blank" rel="noopener noreferrer">
        <span class="sidebar-link-icon">
            <i class="fas fa-globe"></i>
        </span>
        <span>Lihat Website</span>
    </a>

    {{-- FOOTER SIDEBAR --}}
    <div class="sidebar-bottom">
        <div class="sidebar-bottom-title">HMI CABANG PURWOKERTO</div>
        <div class="sidebar-bottom-text">Bergerak, Berjuang, Bermanfaat.</div>
    </div>
</aside>
