<section id="form-pendaftaran" class="registration-section">
    <div class="registration-container">

        <div class="registration-heading" data-reveal>
            <span class="registration-eyebrow">PENDAFTARAN KADER</span>
            <h2>Mulai Perjalananmu Bersama HMI</h2>
            <p>
                Lengkapi formulir berikut untuk menyampaikan minatmu
                bergabung dengan Himpunan Mahasiswa Islam.
            </p>
        </div>

        @if (session('success'))
            <div class="registration-alert registration-alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="registration-alert registration-alert-error" role="alert">
                <strong>Periksa kembali formulir kamu.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('pendaftaran.store') }}"
            method="POST"
            class="registration-form"
        >
            @csrf

            <div class="registration-form-section">
                <h3>01. Identitas Diri</h3>

                <div class="registration-grid">
                    <div class="registration-field registration-field-full">
                        <label for="nama_lengkap">Nama Lengkap <span>*</span></label>
                        <input
                            type="text"
                            id="nama_lengkap"
                            name="nama_lengkap"
                            value="{{ old('nama_lengkap') }}"
                            maxlength="255"
                            autocomplete="name"
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                    </div>

                    <div class="registration-field">
                        <label for="tempat_lahir">Tempat Lahir <span>*</span></label>
                        <input
                            type="text"
                            id="tempat_lahir"
                            name="tempat_lahir"
                            value="{{ old('tempat_lahir') }}"
                            maxlength="100"
                            placeholder="Contoh: Purwokerto"
                            required
                        >
                    </div>

                    <div class="registration-field">
                        <label for="tanggal_lahir">Tanggal Lahir <span>*</span></label>
                        <input
                            type="date"
                            id="tanggal_lahir"
                            name="tanggal_lahir"
                            value="{{ old('tanggal_lahir') }}"
                            required
                        >
                    </div>

                    <div class="registration-field">
                        <label for="jenis_kelamin">Jenis Kelamin <span>*</span></label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih jenis kelamin</option>
                            <option value="laki-laki" @selected(old('jenis_kelamin') === 'laki-laki')>
                                Laki-laki
                            </option>
                            <option value="perempuan" @selected(old('jenis_kelamin') === 'perempuan')>
                                Perempuan
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="registration-form-section">
                <h3>02. Informasi Kontak</h3>

                <div class="registration-grid">
                    <div class="registration-field">
                        <label for="email">Alamat Email <span>*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            maxlength="255"
                            autocomplete="email"
                            placeholder="nama@email.com"
                            required
                        >
                    </div>

                    <div class="registration-field">
                        <label for="whatsapp">Nomor WhatsApp <span>*</span></label>
                        <input
                            type="tel"
                            id="whatsapp"
                            name="whatsapp"
                            value="{{ old('whatsapp') }}"
                            maxlength="20"
                            autocomplete="tel"
                            placeholder="Contoh: 08xxxxxxxxxx"
                            required
                        >
                    </div>

                    <div class="registration-field registration-field-full">
                        <label for="alamat">Alamat Domisili <span>*</span></label>
                        <textarea
                            id="alamat"
                            name="alamat"
                            rows="3"
                            maxlength="1000"
                            autocomplete="street-address"
                            placeholder="Masukkan alamat domisili"
                            required
                        >{{ old('alamat') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="registration-form-section">
                <h3>03. Informasi Pendidikan</h3>

                <div class="registration-grid">
                    <div class="registration-field registration-field-full">
                        <label for="perguruan_tinggi">Perguruan Tinggi <span>*</span></label>
                        <input
                            type="text"
                            id="perguruan_tinggi"
                            name="perguruan_tinggi"
                            value="{{ old('perguruan_tinggi') }}"
                            maxlength="255"
                            placeholder="Nama universitas atau perguruan tinggi"
                            required
                        >
                    </div>

                    <div class="registration-field">
                        <label for="fakultas">Fakultas <span>*</span></label>
                        <input
                            type="text"
                            id="fakultas"
                            name="fakultas"
                            value="{{ old('fakultas') }}"
                            maxlength="255"
                            placeholder="Nama fakultas"
                            required
                        >
                    </div>

                    <div class="registration-field">
                        <label for="program_studi">Program Studi <span>*</span></label>
                        <input
                            type="text"
                            id="program_studi"
                            name="program_studi"
                            value="{{ old('program_studi') }}"
                            maxlength="255"
                            placeholder="Nama program studi"
                            required
                        >
                    </div>

                    <div class="registration-field">
                        <label for="semester">Semester Saat Ini <span>*</span></label>
                        <select id="semester" name="semester" required>
                            <option value="">Pilih semester</option>
                            @foreach (range(1, 14) as $semester)
                                <option
                                    value="{{ $semester }}"
                                    @selected((string) old('semester') === (string) $semester)
                                >
                                    Semester {{ $semester }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="registration-field">
                        <label for="komisariat_id">
                            Komisariat Tujuan <span>*</span>
                        </label>

                        <select id="komisariat_id" name="komisariat_id" required>
                            <option value="">Pilih komisariat tujuan</option>

                            @foreach ($commissariates as $commissariat)
                                <option
                                    value="{{ $commissariat->id }}"
                                    @selected(
                                        (string) old('komisariat_id') ===
                                        (string) $commissariat->id
                                    )
                                >

                                    {{ $commissariat->university }}
                                    @if ($commissariat->faculty)
                                        — {{ $commissariat->faculty }}
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        @error('komisariat_id')
                            <small class="registration-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="registration-field registration-field-full">
                        <label for="motivasi">Motivasi Bergabung <span>*</span></label>
                        <textarea
                            id="motivasi"
                            name="motivasi"
                            rows="5"
                            maxlength="3000"
                            placeholder="Ceritakan alasan dan motivasimu ingin bergabung dengan HMI..."
                            required
                        >{{ old('motivasi') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="registration-consent">
                <label class="registration-checkbox">
                    <input
                        type="checkbox"
                        name="persetujuan"
                        value="1"
                        @checked(old('persetujuan'))
                        required
                    >
                    <span>
                        Saya menyatakan bahwa informasi yang saya berikan benar
                        dan menyetujui pemrosesan data ini untuk keperluan
                        administrasi pendaftaran kader HMI.
                    </span>
                </label>
            </div>

            <button type="submit" class="registration-submit">
                Kirim Pendaftaran
                <span aria-hidden="true">→</span>
            </button>

            <p class="registration-note">
                Tanda <span>*</span> menunjukkan kolom yang wajib diisi.
            </p>
        </form>
    </div>
</section>
