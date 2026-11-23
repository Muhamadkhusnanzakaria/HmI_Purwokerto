<footer class="site-footer">
    <div class="footer-main">
        <div class="footer-container">

            {{-- KOLOM 1: IDENTITAS --}}
            <div class="footer-brand">
                <a href="{{ url('/') }}" class="footer-brand-link">
                    <img
                        src="{{ asset('images/hmipwt.png') }}"
                        alt="Logo HMI Cabang Purwokerto">

                    <div class="footer-brand-name">
                        <strong>HMI Cabang</strong>
                        <span>Purwokerto Digital Hub</span>
                    </div>
                </a>

                <p class="footer-description">
                    Ruang informasi dan dokumentasi Himpunan Mahasiswa
                    Islam Cabang Purwokerto untuk mengenal organisasi,
                    mengikuti kegiatan, serta terhubung dengan komisariat
                    dan keluarga besar KAHMI.
                </p>
            </div>

            {{-- KOLOM 2: NAVIGASI --}}
            <div class="footer-column">
                <h3 class="footer-heading">Navigasi</h3>

                <ul class="footer-links">
                    <li>
                        <a href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ url('/profil') }}">Profil</a>
                    </li>
                    <li>
                        <a href="{{ url('/organisasi') }}">
                            Struktur Organisasi
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/komisariat') }}">
                            Komisariat
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/event') }}">Event</a>
                    </li>
                </ul>
            </div>

            {{-- KOLOM 3: INFORMASI --}}
            <div class="footer-column">
                <h3 class="footer-heading">Informasi</h3>

                <ul class="footer-links">
                    <li>
                        <a href="{{ url('/kahmi') }}">KAHMI</a>
                    </li>
                    <li>
                        <a href="{{ url('/gallery') }}">Galeri</a>
                    </li>
                    <li>
                        <a href="{{ url('/pendaftaran') }}">
                            Pendaftaran Kader
                        </a>
                    </li>
                </ul>
            </div>

            {{-- KOLOM 4: KONTAK --}}
            <div class="footer-column footer-contact">
                <h3 class="footer-heading">Hubungi Kami</h3>

                <p class="footer-contact-description">
                    Ingin mengetahui lebih lanjut tentang HMI Cabang
                    Purwokerto atau kegiatan organisasi?
                </p>

                {{-- Ganti dengan kontak resmi setelah tersedia --}}
                <div class="footer-contact-item">
                    <span class="footer-contact-label">
                        Email
                    </span>

                    <span class="footer-contact-value">
                        Informasi kontak menyusul
                    </span>
                </div>

                <div class="footer-contact-item">
                    <span class="footer-contact-label">
                        Media Sosial
                    </span>

                    <span class="footer-contact-value">
                        Informasi akun menyusul
                    </span>
                </div>
            </div>

        </div>
    </div>

    {{-- COPYRIGHT --}}
    <div class="footer-bottom">
        <div class="footer-bottom-container">
            <p>
                &copy; {{ date('Y') }}
                HMI Cabang Purwokerto Digital Hub.
                Seluruh hak cipta dilindungi.
            </p>

            <a href="{{ url('/') }}" class="footer-back-home">
                Kembali ke Beranda ↑
            </a>
        </div>
    </div>
</footer>
