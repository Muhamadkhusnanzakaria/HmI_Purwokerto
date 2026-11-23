<section class="commissariats-section" id="komisariat">
    <div class="commissariats-container">

        {{-- Header --}}
        <div class="commissariats-header" data-reveal>
            <span class="commissariats-label">
                KELUARGA BESAR HMI
            </span>

            <h2>Komisariat HMI</h2>

            <p>
                Mengenal komisariat di lingkungan HMI Cabang
                Purwokerto sebagai ruang pengembangan kader,
                intelektualitas, dan pengabdian kepada masyarakat.
            </p>
        </div>

        {{-- Daftar Komisariat --}}

        <div class="commissariats-grid">

            @forelse ($commissariates as $index => $commissariat)

            @php
            $name = $commissariat->organization_name;
            $initial = \Illuminate\Support\Str::upper(
            \Illuminate\Support\Str::substr($name, 0, 2)
            );
            @endphp

            <article class="commissariat-card" data-reveal>

                {{-- Logo --}}
                <div class="commissariat-card-top">
                    <span class="commissariat-number">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>

                    <div class="commissariat-logo">
                        @if (!empty($commissariat->photo))
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($commissariat->photo) }}"
                            alt="Logo {{ $name }}"
                            loading="lazy"
                            onerror="this.style.display='none'">
                        @else
                        <span>{{ $initial }}</span>
                        @endif
                    </div>
                </div>

                {{-- Informasi --}}
                <div class="commissariat-card-body">

                    <span class="commissariat-category">
                        KOMISARIAT
                    </span>

                    <h3>{{ $name }}</h3>

                    <p class="commissariat-campus">
                        {{ $commissariat->university ?? '-' }}
                    </p>

                    <p class="commissariat-description">
                        {{ $commissariat->address ?? 'Informasi komisariat belum tersedia.' }}
                    </p>

                    {{-- Tombol Profil --}}
                    <a
                        href="{{ url('/komisariat') }}"
                        class="commissariat-link"
                        aria-label="Lihat daftar komisariat">
                        Lihat Profil
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                </div>

            </article>

            @empty

            <p>Belum ada data komisariat aktif yang tersedia.</p>

            @endforelse

        </div>


        {{-- Footer Section --}}
        <div class="commissariats-footer" data-reveal>
            <p>
                Ingin mengenal lebih jauh tentang komisariat
                di HMI Cabang Purwokerto?
            </p>

            <a href="#kontak" class="commissariats-contact-button">
                Hubungi HMI Cabang
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

    </div>
</section>
