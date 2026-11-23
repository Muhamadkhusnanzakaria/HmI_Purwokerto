<section class="about-section" id="tentang">
    <div class="about-container">

        {{-- Informasi Tentang Kami --}}
        <div class="about-content" data-reveal>

            <div class="about-text" data-reveal>
                <span class="section-label">TENTANG KAMI</span>

                <h2 class="about-title" data-reveal>
                    Wadah Kaderisasi,<br>
                    Keilmuan, dan <span>Pengabdian</span>
                </h2>

                <p class="about-description" data reveal>
                    HMI Cabang Purwokerto merupakan bagian dari Himpunan
                    Mahasiswa Islam yang berkomitmen membentuk kader
                    berintegritas, kritis, dan berdaya guna bagi umat,
                    bangsa, dan peradaban melalui proses kaderisasi,
                    pengembangan keilmuan, serta pengabdian yang
                    berdampak nyata.
                </p>

                <a href="#visi-misi" class="about-button" data-reveal>
                    Selengkapnya
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            {{-- Foto kegiatan --}}
            <div class="about-visual">
                <div class="about-image" data-reveal="left">
                    <img
                        src="{{ asset('/images/IMG_0218.JPG') }}"
                        alt="Dokumentasi kegiatan HMI Cabang Purwokerto"
                        loading="lazy"
                    >
                </div>

                <div class="about-quote" data-reveal="right">
                    <span class="quote-mark" aria-hidden="true">“</span>

                    <blockquote>
                        HMI untuk terbentuknya insan akademis,
                        pencipta, pengabdi yang bernafaskan Islam
                        dan bertanggung jawab atas terwujudnya
                        masyarakat adil makmur yang diridhai Allah SWT.
                    </blockquote>

                    <p>— Nilai Dasar HMI</p>
                </div>
            </div>

        </div>

        {{-- Visi, Misi, dan Nilai Dasar --}}
        <div class="about-cards" id="visi-misi">

            <article class="about-card vision-card" data-reveal>
                <div class="about-card-heading">
                    <div class="about-card-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48" fill="none">
                            <circle cx="16" cy="20" r="8"
                                stroke="currentColor" stroke-width="3"/>
                            <circle cx="32" cy="20" r="8"
                                stroke="currentColor" stroke-width="3"/>
                            <path d="M7 34c2-7 16-7 18 0M23 34c2-7 16-7 18 0"
                                stroke="currentColor" stroke-width="3"
                                stroke-linecap="round"/>
                            <path d="M20 20h8"
                                stroke="currentColor" stroke-width="3"/>
                        </svg>
                    </div>

                    <h3>Visi</h3>
                </div>

                <p>
                    Terwujudnya kader HMI yang berilmu, berakhlak,
                    berdaya guna, dan berkontribusi nyata bagi masyarakat.
                </p>
            </article>

            <article class="about-card mission-card" data-reveal>
                <div class="about-card-heading">
                    <div class="about-card-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48" fill="none">
                            <circle cx="24" cy="24" r="17"
                                stroke="currentColor" stroke-width="3"/>
                            <circle cx="24" cy="24" r="10"
                                stroke="currentColor" stroke-width="3"/>
                            <circle cx="24" cy="24" r="3"
                                fill="currentColor"/>
                            <path d="M28 20 40 8"
                                stroke="currentColor" stroke-width="3"
                                stroke-linecap="round"/>
                            <path d="M32 8h8v8"
                                stroke="currentColor" stroke-width="3"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <h3>Misi</h3>
                </div>

                <ol class="mission-list">
                    <li>
                        <span>1</span>
                        <p>Menyelenggarakan kaderisasi yang berkualitas dan berkelanjutan.</p>
                    </li>

                    <li>
                        <span>2</span>
                        <p>Mengembangkan intelektualitas dan wawasan keislaman.</p>
                    </li>

                    <li>
                        <span>3</span>
                        <p>Melakukan pengabdian kepada masyarakat secara nyata.</p>
                    </li>

                    <li>
                        <span>4</span>
                        <p>Membangun sinergi dengan berbagai pihak.</p>
                    </li>
                </ol>
            </article>

            <article class="about-card values-card" data-reveal>
                <div class="about-card-heading">
                    <div class="about-card-icon star-icon" aria-hidden="true">
                        ★
                    </div>

                    <h3>Nilai Dasar</h3>
                </div>

                <div class="values-list">
                    <span>Keislaman</span>
                    <span>Keindonesiaan</span>
                    <span>Keilmuan</span>
                    <span>Kemandirian</span>
                    <span>Kepedulian</span>
                    <span>Kolaborasi</span>
                </div>
            </article>

        </div>

    </div>
</section>
