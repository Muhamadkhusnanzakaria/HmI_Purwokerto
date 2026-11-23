<section class="kahmi-profile-page">
    <div class="kahmi-profile-container">

        {{-- Breadcrumb --}}
        <nav class="kahmi-profile-breadcrumb" aria-label="Breadcrumb" data-reveal>
            <a href="{{ url('/') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('kahmi') }}">KAHMI</a>
            <span>/</span>
            <a href="{{ route('kahmi') }}#direktori-alumni">
                Direktori Alumni
            </a>
            <span>/</span>
            <span aria-current="page">Detail Profil</span>
        </nav>

        {{-- Header Profil --}}
        <div class="kahmi-profile-header" data-reveal>

            <div class="kahmi-profile-identity">

                <div class="kahmi-profile-photo">
                    <span aria-hidden="true">A</span>
                </div>

                <div class="kahmi-profile-heading">
                    <span class="kahmi-profile-label">
                        PROFIL ALUMNI KAHMI
                    </span>

                    <h1>Nama Alumni</h1>

                    <p class="kahmi-profile-profession">
                        Bidang Profesi / Keahlian
                    </p>

                    <div class="kahmi-profile-tags">
                        <span>Alumni HMI</span>
                        <span>Purwokerto</span>
                    </div>
                </div>

            </div>

            <div class="kahmi-profile-header-action">
                <span class="kahmi-profile-status">
                    CONTOH TAMPILAN
                </span>

                <a
                    href="{{ route('kahmi') }}#direktori-alumni"
                    class="kahmi-profile-back"
                >
                    <span>←</span>
                    Kembali ke Direktori
                </a>
            </div>

        </div>

        {{-- Konten Profil --}}
        <div class="kahmi-profile-layout">

            <main class="kahmi-profile-main">

                {{-- Tentang Alumni --}}
                <section class="kahmi-profile-section">
                    <div class="kahmi-profile-section-heading">
                        <span>01</span>
                        <h2>Tentang Alumni</h2>
                    </div>

                    <p>
                        Bagian ini digunakan untuk menampilkan ringkasan
                        profil alumni, perjalanan profesional, serta
                        aktivitas yang relevan dengan kontribusinya
                        kepada masyarakat.
                    </p>

                    <p>
                        Informasi akan diisi berdasarkan data yang
                        telah diverifikasi dan disetujui oleh pemilik
                        profil untuk dipublikasikan.
                    </p>
                </section>

                {{-- Bidang Keahlian --}}
                <section class="kahmi-profile-section">
                    <div class="kahmi-profile-section-heading">
                        <span>02</span>
                        <h2>Bidang Keahlian</h2>
                    </div>

                    <div class="kahmi-profile-expertise">
                        <span>Bidang keahlian 1</span>
                        <span>Bidang keahlian 2</span>
                        <span>Bidang keahlian 3</span>
                    </div>

                    <p class="kahmi-profile-placeholder-note">
                        Daftar keahlian di atas merupakan placeholder.
                        Keahlian sebenarnya akan diambil dari data profil.
                    </p>
                </section>

                {{-- Pengalaman --}}
                <section class="kahmi-profile-section">
                    <div class="kahmi-profile-section-heading">
                        <span>03</span>
                        <h2>Pengalaman & Kontribusi</h2>
                    </div>

                    <div class="kahmi-profile-experience">
                        <div class="kahmi-experience-marker"></div>

                        <div>
                            <span class="kahmi-experience-label">
                                PENGALAMAN PROFESIONAL
                            </span>

                            <h3>Informasi Pengalaman</h3>

                            <p>
                                Bagian ini dapat memuat pengalaman kerja,
                                kegiatan organisasi, atau kontribusi sosial
                                yang telah diverifikasi dan disetujui
                                untuk ditampilkan.
                            </p>
                        </div>
                    </div>
                </section>

            </main>

            {{-- Sidebar --}}
            <aside class="kahmi-profile-sidebar">

                <div class="kahmi-profile-sidebar-card">
                    <span class="kahmi-sidebar-eyebrow">
                        INFORMASI PROFIL
                    </span>

                    <h3>Ringkasan</h3>

                    <div class="kahmi-profile-info-item">
                        <span>Bidang</span>
                        <strong>Belum diisi</strong>
                    </div>

                    <div class="kahmi-profile-info-item">
                        <span>Domisili</span>
                        <strong>Belum diisi</strong>
                    </div>

                    <div class="kahmi-profile-info-item">
                        <span>Organisasi / Profesi</span>
                        <strong>Belum diisi</strong>
                    </div>

                    <p class="kahmi-profile-sidebar-note">
                        Informasi hanya ditampilkan jika tersedia
                        dan diizinkan oleh pemilik profil.
                    </p>
                </div>

                <div class="kahmi-profile-sidebar-card kahmi-profile-contact">
                    <span class="kahmi-sidebar-eyebrow">
                        JEJARING ALUMNI
                    </span>

                    <h3>Bangun Kolaborasi</h3>

                    <p>
                        Direktori ini dirancang untuk mendukung
                        silaturahmi dan kolaborasi ant alumni.
                    </p>

                    <a href="{{ route('kahmi') }}#direktori-alumni">
                        Jelajahi Alumni
                        <span>↗</span>
                    </a>
                </div>

            </aside>

        </div>

        {{-- Catatan --}}
        <div class="kahmi-profile-disclaimer">
            <span>i</span>

            <p>
                Halaman ini merupakan rancangan tampilan. Informasi profil
                alumni sebenarnya akan ditampilkan setelah data tersedia,
                diverifikasi, dan memperoleh persetujuan publikasi.
            </p>
        </div>

    </div>
</section>
