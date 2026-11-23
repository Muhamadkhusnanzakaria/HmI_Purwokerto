
<header class="site-header">
    <div class="container navbar">

        {{-- Identitas organisasi --}}
        <a href="{{ url('/') }}" class="brand" aria-label="HMI Cabang Purwokerto - Beranda">
            <span class="brand-logo">
                <img
                    src="{{ asset('images/LogoHMIPurwokerto.jpg') }}"
                    alt="Logo HMI Cabang Purwokerto"
                >
            </span>

            <span class="brand-text">
                <span class="brand-name">HMI CABANG<br>PURWOKERTO</span>
                <span class="brand-caption">DIGITAL HUB</span>
            </span>
        </a>

        {{-- Tombol menu mobile --}}
        <button
            class="menu-toggle"
            id="menuToggle"
            type="button"
            aria-label="Buka navigasi"
            aria-controls="navMenu"
            aria-expanded="false"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        {{-- Navigasi utama --}}
        <nav class="nav-menu" id="navMenu" aria-label="Navigasi utama">
            <a href="{{ url('/') }}"
                class="{{ request()->is('/') ? 'active' : '' }}">
                Beranda
            </a>

            <a href="{{ url('/tentang') }}"
                class="{{ request()->is('tentang*') ? 'active' : '' }}">
                Tentang
            </a>

            <a href="{{ route('struktur-organisasi') }}"
                class="{{ request()->is('struktur-organisasi*') ? 'active' : '' }}">
                Struktur Organisasi
            </a>

            <a href="{{ url('/komisariat') }}"
                class="{{ request()->is('komisariat*') ? 'active' : '' }}">
                Komisariat
            </a>

            <a href="{{ url('/kahmi') }}"
                class="{{ request()->is('kahmi*') ? 'active' : '' }}">
                KAHMI
            </a>

            <a href="{{ url('/berita') }}"
                class="{{ request()->is('berita*') ? 'active' : '' }}">
                Berita
            </a>

            <a href="{{ url('/agenda') }}"
                class="{{ request()->is('agenda*') ? 'active' : '' }}">
                Agenda
            </a>

            <a href="{{ url('/galeri') }}"
                class="{{ request()->is('galeri*') ? 'active' : '' }}">
                Galeri
            </a>

            <a href="{{ url('/kontak') }}"
                class="{{ request()->is('kontak*') ? 'active' : '' }}">
                Kontak
            </a>
        </nav>

        {{-- Tombol masuk --}}
        <a href="{{ route('admin.login') }}" class="login-button">
            <span>Masuk</span>
            <span class="login-arrow" aria-hidden="true">→</span>
        </a>

    </div>
</header>
