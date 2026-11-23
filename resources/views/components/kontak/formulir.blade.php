<section class="contact-form-section" id="form-kontak">
    <div class="contact-form-container">

        {{-- Heading --}}
        <div class="contact-form-heading" data-reveal>
            <span class="contact-form-eyebrow">KIRIM PESAN</span>

            <h2>
                Mari Mulai <span>Percakapan.</span>
            </h2>

            <p>
                Sampaikan pertanyaan, aspirasi, atau rencana kolaborasi
                Anda melalui formulir berikut.
            </p>
        </div>

        <div class="contact-form-layout">

            {{-- Informasi Samping --}}
            <aside class="contact-form-aside">

                <div class="contact-aside-content">
                    <span class="contact-aside-label">
                        HMI CABANG PURWOKERTO
                    </span>

                    <h3>
                        Setiap percakapan adalah awal dari perubahan.
                    </h3>

                    <p>
                        Kami terbuka untuk berdiskusi, bertukar gagasan,
                        dan menjajaki kolaborasi yang bermanfaat.
                    </p>
                </div>

                <div class="contact-aside-decoration" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                <div class="contact-aside-footer">
                    <span class="contact-aside-line"></span>
                    <span>BERGERAK · BERJUANG · BERKONTRIBUSI</span>
                </div>

            </aside>

            {{-- Formulir --}}
            <div class="contact-form-panel">

                <div class="contact-form-panel-heading">
                    <h3>Kirim Pesan kepada Kami</h3>

                    <p>
                        Silakan isi data berikut dan sampaikan pesan Anda
                        kepada HMI Cabang Purwokerto.
                    </p>
                </div>

                {{-- Notifikasi status akan digunakan saat backend aktif --}}
                @if (session('success'))
                    <div class="contact-form-alert contact-form-alert-success"
                         role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="contact-form-alert contact-form-alert-error"
                         role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="contact-form-alert contact-form-alert-error"
                         role="alert">
                        Mohon periksa kembali data yang kamu masukkan.
                    </div>
                @endif

                <form
                    class="contact-message-form"
                    id="contactMessageForm"
                    method="POST"
                    action="{{ url('/kontak') }}"
                >
                    @csrf

                    <div class="contact-form-row">

                        <div class="contact-field">
                            <label for="contact_name">
                                Nama Lengkap <span>*</span>
                            </label>

                            <input
                                type="text"
                                id="contact_name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                maxlength="100"
                                autocomplete="name"
                                required
                            >

                            @error('name')
                                <small class="contact-field-error">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        <div class="contact-field">
                            <label for="contact_email">
                                Alamat Email <span>*</span>
                            </label>

                            <input
                                type="email"
                                id="contact_email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                maxlength="150"
                                autocomplete="email"
                                required
                            >

                            @error('email')
                                <small class="contact-field-error">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                    </div>

                    <div class="contact-form-row">

                        <div class="contact-field">
                            <label for="contact_phone">
                                Nomor WhatsApp
                                <span class="contact-optional">
                                    (Opsional)
                                </span>
                            </label>

                            <input
                                type="tel"
                                id="contact_phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                placeholder="Contoh: 08xxxxxxxxxx"
                                maxlength="25"
                                autocomplete="tel"
                            >

                            @error('phone')
                                <small class="contact-field-error">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        <div class="contact-field">
                            <label for="contact_category">
                                Kategori Pesan <span>*</span>
                            </label>

                            <select
                                id="contact_category"
                                name="category"
                                required
                            >
                                <option value="">Pilih kategori</option>

                                <option value="Informasi"
                                    @selected(old('category') === 'Informasi')>
                                    Informasi Umum
                                </option>

                                <option value="Kerja Sama"
                                    @selected(old('category') === 'Kerja Sama')>
                                    Kerja Sama
                                </option>

                                <option value="Kegiatan"
                                    @selected(old('category') === 'Kegiatan')>
                                    Kegiatan dan Agenda
                                </option>

                                <option value="Perkaderan"
                                    @selected(old('category') === 'Perkaderan')>
                                    Perkaderan
                                </option>

                                <option value="KAHMI"
                                    @selected(old('category') === 'KAHMI')>
                                    KAHMI dan Alumni
                                </option>

                                <option value="Lainnya"
                                    @selected(old('category') === 'Lainnya')>
                                    Lainnya
                                </option>
                            </select>

                            @error('category')
                                <small class="contact-field-error">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                    </div>

                    <div class="contact-field">
                        <label for="contact_subject">
                            Subjek Pesan <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="contact_subject"
                            name="subject"
                            value="{{ old('subject') }}"
                            placeholder="Tuliskan topik pesan"
                            maxlength="150"
                            required
                        >

                        @error('subject')
                            <small class="contact-field-error">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <div class="contact-field">
                        <label for="contact_message">
                            Isi Pesan <span>*</span>
                        </label>

                        <textarea
                        id="contact_message"
                        name="message"
                        rows="6"
                        maxlength="5000"
                        placeholder="Tuliskan pertanyaan, pesan, atau kebutuhan Anda di sini..."required
                        >{{ old('message') }}</textarea>

                        <div class="contact-message-hint">
                            <span>Jelaskan kebutuhanmu dengan jelas.</span>
                            <span>Maks. 5.000 karakter</span>
                        </div>

                        @error('message')
                            <small class="contact-field-error">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="contact-submit-button"
                        id="contactSubmitButton"
                    >
                        <span>Kirim Pesan</span>

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                    </button>

                    <p class="contact-form-privacy">
                        Informasi yang kamu kirimkan akan digunakan
                        untuk menindaklanjuti pesanmu.
                    </p>

                </form>
                @if (session('success'))
                    <div class="alert alert-success" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>
