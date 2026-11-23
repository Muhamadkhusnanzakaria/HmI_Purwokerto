
<section class="organization-section" id="struktur-organisasi">
    <div class="organization-container">

        {{-- Section Header --}}
        <div class="organization-header" data-reveal>
            <span class="organization-label">KEPENGURUSAN</span>
            <h2>Struktur Organisasi</h2>
            <p>
                Mengenal jajaran pengurus HMI Cabang Purwokerto
                yang berkomitmen membangun kader dan organisasi
                yang progresif.
            </p>
        </div>

        @if ($period)

            {{-- Ketua Umum --}}
            @if ($chairperson)
                <div class="organization-chairman" data-reveal>
                    <div class="chairman-image">
                        <img
                            src="{{ $chairperson->photo
                                ? \Illuminate\Support\Facades\Storage::disk($chairperson->photo->disk)->url($chairperson->photo->path)
                                : asset('images/organization/default.jpg') }}"
                            alt="{{ $chairperson->photo?->alt_text ?? $chairperson->name }}"
                            loading="lazy"
                        >
                    </div>

                    <div class="chairman-content">
                        <span class="chairman-label">PIMPINAN CABANG</span>
                        <h3>{{ $chairperson->name }}</h3>
                        <p class="chairman-position">
                            {{ $chairperson->position }}
                        </p>
                        <p class="chairman-description">
                            Memimpin arah gerak organisasi,
                            mengoordinasikan kepengurusan, serta
                            mendorong pengembangan kader dan
                            kontribusi HMI bagi masyarakat.
                        </p>
                    </div>
                </div>
            @endif

            {{-- Pengurus Inti --}}
            <div class="organization-core">

                @foreach ([
                    ['member' => $secretary, 'image' => 'sekretaris-umum.jpg'],
                    ['member' => $treasurer, 'image' => 'bendahara-umum.jpg'],
                ] as $item)

                    @if ($item['member'])
                        <article class="organization-card" data-reveal>
                            <div class="organization-photo">
                                <img
                                    src="{{ $item['member']->photo
                                    ? \Illuminate\Support\Facades\Storage::disk($item['member']->photo->disk)->url($item['member']->photo->path)
                                    : asset('images/organization/default.jpg') }}"
                                    alt="{{ $item['member']->photo?->alt_text ?? $item['member']->name }}"
                                    loading="lazy"
                                >
                            </div>

                            <div class="organization-card-content">
                                <span class="organization-role">
                                    PENGURUS INTI
                                </span>
                                <h3>{{ $item['member']->name }}</h3>
                                <p>{{ $item['member']->position }}</p>
                            </div>
                        </article>
                    @endif

                @endforeach

            </div>

            {{-- Bidang dan Departemen --}}
            <div class="organization-subheading" data-reveal>
                <h3>Bidang dan Departemen</h3>
                <p>
                    Pengurus yang menjalankan program kerja sesuai
                    bidang dan tanggung jawab masing-masing.
                </p>
            </div>

            <div class="organization-grid">

                @foreach ($departments as $department)
                    @foreach ($department->members as $member)

                        {{-- Ketua Umum dan pengurus inti tidak diulang --}}
                        @if (!in_array(
                            mb_strtolower(trim($member->position)),
                            ['ketua umum', 'sekretaris umum', 'bendahara umum'],
                            true
                        ))
                            <article
                                class="organization-card organization-card-small"
                                data-reveal
                            >
                                <div class="organization-photo">
                                    <img
                                        src="{{ $member->photo
                                        ? \Illuminate\Support\Facades\Storage::disk($member->photo->disk)->url($member->photo->path)
                                        : asset('images/organization/default.jpg') }}"
                                        alt="{{ $member->photo?->alt_text ?? $member->name }}"
                                        loading="lazy"
                                    >
                                </div>

                                <div class="organization-card-content">
                                    <h3>{{ $member->name }}</h3>
                                    <p>{{ $member->position }}</p>
                                </div>
                            </article>
                        @endif

                    @endforeach
                @endforeach

            </div>

        @else

            <div class="organization-empty" data-reveal>
                <p>
                    Data kepengurusan belum tersedia.
                    Silakan periksa kembali data periode aktif
                    melalui halaman admin.
                </p>
            </div>

        @endif

    </div>
</section>

