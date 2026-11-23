<section class="commissariat-map-section" id="peta-komisariat">
    <div class="commissariat-map-container">

        {{-- Informasi di sebelah kiri --}}
        <div class="commissariat-map-content" data-reveal>
            <span class="map-eyebrow">JARINGAN WILAYAH</span>

            <h2>
                Peta Sebaran
                <span>Komisariat</span>
            </h2>

            <p>
                Temukan persebaran komisariat HMI Cabang Purwokerto
                di berbagai perguruan tinggi. Peta akan dilengkapi
                dengan lokasi masing-masing komisariat setelah data
                alamat dan koordinat terverifikasi.
            </p>

            <div class="map-information">
                <span class="map-information-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                        <circle cx="12" cy="10" r="2.5"/>
                    </svg>
                </span>

                <div>
                    <strong>Wilayah Purwokerto dan sekitarnya</strong>
                    <span>Lokasi komisariat akan ditambahkan secara bertahap.</span>
                </div>
            </div>

            <a
                href="https://www.openstreetmap.org/?mlat=-7.424&mlon=109.239&zoom=13"
                class="commissariat-map-button"
                target="_blank"
                rel="noopener noreferrer"
            >
                Buka Peta Lengkap
                <span aria-hidden="true">↗</span>
            </a>
        </div>

        {{-- Area peta interaktif --}}
        <div class="commissariat-map-visual" data-reveal>
            <div
                id="commissariat-leaflet-map"
                class="commissariat-leaflet-map"
                role="application"
                aria-label="Peta wilayah Purwokerto"
            ></div>

            <div class="map-overlay-label">
                <span class="map-label-dot"></span>
                <span>Peta wilayah Purwokerto</span>
            </div>

            <div class="map-zoom-note">
                Gunakan tombol + dan − untuk memperbesar atau memperkecil peta.
            </div>
        </div>

    </div>
</section>

@push('styles')
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mapElement = document.getElementById('commissariat-leaflet-map');

            if (!mapElement || typeof L === 'undefined') {
                return;
            }

            // Titik tengah wilayah, bukan lokasi komisariat tertentu.
            const purwokertoCenter = [-7.424, 109.239];

            const map = L.map(mapElement, {
                scrollWheelZoom: false
            }).setView(purwokertoCenter, 13);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a>'
            }).addTo(map);

            // Belum menambahkan marker komisariat karena koordinat
            // resmi masing-masing komisariat belum tersedia.

            // Aktifkan zoom dengan roda mouse setelah pengunjung
            // mengklik area peta.
            map.on('click', function () {
                map.scrollWheelZoom.enable();
            });

            // Membantu peta menyesuaikan ukuran ketika ditampilkan.
            setTimeout(function () {
                map.invalidateSize();
            }, 200);
        });
    </script>
@endpush
