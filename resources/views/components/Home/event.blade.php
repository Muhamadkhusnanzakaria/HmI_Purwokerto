<section class="event-section" id="event">
    <div class="event-container">

        {{-- HEADER SECTION --}}
        <div class="event-header" data-reveal>
            <div class="event-heading">
                <span class="event-eyebrow">
                    <span class="event-eyebrow-line"></span>
                    KABAR KEGIATAN
                </span>

                <h2>
                    Event &amp; <span>Kegiatan</span>
                </h2>

                <p>
                    Temukan berbagai event, diskusi, pelatihan, dan kegiatan
                    kolaboratif HMI Cabang Purwokerto.
                </p>
            </div>

            <a href="{{ url('/event') }}" class="event-view-all">
                Lihat Semua Event
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>


        {{-- EVENT CONTENT --}}
        <div class="event-grid">

            @if ($featuredEvent)

            {{-- FEATURED EVENT --}}
            <article class="event-featured" data-reveal>
                <div class="event-featured-image">

                    @if ($featuredEvent->featuredImage)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk($featuredEvent->featuredImage->disk ?: 'public')->url($featuredEvent->featuredImage->path) }}"
                        alt="{{ $featuredEvent->title }}"
                        loading="lazy">
                    @else
                    <img
                        src="{{ asset('images/organization/default.jpg') }}"
                        alt="{{ $featuredEvent->title }}"
                        loading="lazy">
                    @endif

                    <span class="event-featured-badge">
                        EVENT UNGGULAN
                    </span>

                    <div class="event-featured-overlay"></div>

                    <div class="event-featured-content">
                        <span class="event-category">
                            {{ $featuredEvent->organization->name ?? 'Agenda HMI' }}
                        </span>

                        <h3>{{ $featuredEvent->title }}</h3>

                        <p>
                            {{ \Illuminate\Support\Str::limit(
                            strip_tags($featuredEvent->description ?? ''),
                            150
                        ) }}
                        </p>

                        <div class="event-featured-meta">
                            <span>
                                <span aria-hidden="true">&#128197;</span>
                                {{ \Illuminate\Support\Carbon::parse($featuredEvent->starts_at)->translatedFormat('d M Y, H:i') }}
                            </span>

                            <span>
                                <span aria-hidden="true">&#128205;</span>
                                {{ $featuredEvent->location ?: 'Lokasi menyusul' }}
                            </span>
                        </div>
                    </div>
                </div>
            </article>

            @else

            <article class="event-featured" data-reveal>
                <div class="event-featured-image">
                    <img
                        src="{{ asset('images/organization/default.jpg') }}"
                        alt="Agenda HMI"
                        loading="lazy">

                    <div class="event-featured-overlay"></div>

                    <div class="event-featured-content">
                        <span class="event-category">AGENDA HMI</span>
                        <h3>Belum Ada Agenda Mendatang</h3>
                        <p>
                            Agenda kegiatan berikutnya akan ditampilkan
                            setelah dipublikasikan melalui halaman admin.
                        </p>
                    </div>
                </div>
            </article>

            @endif

            {{-- EVENT LIST --}}
            <div class="event-list">

                @forelse ($otherEvents as $event)
                <article class="event-card" data-reveal>

                    <div class="event-date">
                        <span class="event-date-icon" aria-hidden="true">
                            &#128197;
                        </span>
                    </div>

                    <div class="event-card-content">
                        <span class="event-category">
                            {{ $event->organization->name ?? 'Agenda HMI' }}
                        </span>

                        <h3>{{ $event->title }}</h3>

                        <div class="event-card-meta">
                            <span>
                                {{ \Illuminate\Support\Carbon::parse($event->starts_at)->translatedFormat('d M Y, H:i') }}
                            </span>

                            <span class="event-meta-dot"></span>

                            <span>
                                {{ $event->location ?: 'Lokasi menyusul' }}
                            </span>
                        </div>
                    </div>

                    <a
                        href="{{ url('/event') }}"
                        class="event-card-arrow"
                        aria-label="Lihat daftar agenda: {{ $event->title }}">
                        &rarr;
                    </a>
                </article>

                @empty
                @if ($featuredEvent)
                <p>Belum ada agenda lain yang akan datang.</p>
                @endif
                @endforelse

            </div>
        </div>


        {{-- FOOTER SECTION --}}
        <div class="event-footer" data-reveal>
            <p>
                Ikuti perkembangan event dan kegiatan HMI Cabang Purwokerto.
            </p>

            <a href="{{ url('/agenda') }}" class="event-footer-link">
                Jelajahi Event
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

    </div>
</section>
