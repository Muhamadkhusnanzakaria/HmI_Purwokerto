@extends('admin.layout.app')

@section('title', 'Detail Pendaftaran Kader')
@section('page-heading', 'Detail Pendaftaran Kader')

@section('content')
    @php
        $statusList = [
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'sedang_diverifikasi' => 'Sedang Diverifikasi',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            'diterima' => 'Diterima',
            'ditolak' => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
        ];
    @endphp

    @if (session('success'))
        <div class="admin-alert admin-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="admin-alert admin-alert-error">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <h2>Informasi Pendaftar</h2>
                <p>Nomor pendaftaran: {{ $pendaftaranKader->nomor_pendaftaran }}</p>
            </div>

            <a href="{{ route('admin.pendaftaran-kader.index') }}"
               class="admin-button admin-button-secondary">
                ← Kembali
            </a>
        </div>

        <div class="system-info-grid">
            <div class="system-info-card">
                <span class="system-info-label">Nama Lengkap</span>
                <strong>{{ $pendaftaranKader->nama_lengkap }}</strong>
            </div>

            <div class="system-info-card">
                <span class="system-info-label">Status Pendaftaran</span>
                <strong>
                    {{ $statusList[$pendaftaranKader->status] ?? $pendaftaranKader->status }}
                </strong>
            </div>

            <div class="system-info-card">
                <span class="system-info-label">Tanggal Pendaftaran</span>
                <strong>{{ $pendaftaranKader->created_at?->format('d M Y, H:i') ?? '-' }}</strong>
            </div>
        </div>
    </section>

    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <h2>Data Pribadi</h2>
                <p>Informasi identitas calon kader.</p>
            </div>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <span>Tempat Lahir</span>
                <strong>{{ $pendaftaranKader->tempat_lahir }}</strong>
            </div>

            <div class="detail-item">
                <span>Tanggal Lahir</span>
                <strong>{{ $pendaftaranKader->tanggal_lahir?->format('d M Y') ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Jenis Kelamin</span>
                <strong>{{ ucfirst($pendaftaranKader->jenis_kelamin) }}</strong>
            </div>

            <div class="detail-item">
                <span>Email</span>
                <strong>{{ $pendaftaranKader->email }}</strong>
            </div>

            <div class="detail-item">
                <span>WhatsApp</span>
                <strong>{{ $pendaftaranKader->whatsapp }}</strong>
            </div>

            <div class="detail-item">
                <span>Alamat</span>
                <strong>{{ $pendaftaranKader->alamat }}</strong>
            </div>
        </div>
    </section>

    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <h2>Data Pendidikan</h2>
                <p>Informasi perguruan tinggi dan komisariat.</p>
            </div>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <span>Perguruan Tinggi</span>
                <strong>{{ $pendaftaranKader->perguruan_tinggi }}</strong>
            </div>

            <div class="detail-item">
                <span>Fakultas</span>
                <strong>{{ $pendaftaranKader->fakultas }}</strong>
            </div>

            <div class="detail-item">
                <span>Program Studi</span>
                <strong>{{ $pendaftaranKader->program_studi }}</strong>
            </div>

            <div class="detail-item">
                <span>Semester</span>
                <strong>{{ $pendaftaranKader->semester }}</strong>
            </div>

            <div class="detail-item">
                <span>ID Komisariat</span>
                <strong>{{ $pendaftaranKader->komisariat_id ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Persetujuan Data</span>
                <strong>{{ $pendaftaranKader->persetujuan_data ? 'Disetujui' : 'Belum disetujui' }}</strong>
            </div>
        </div>

        <div class="detail-item detail-full">
            <span>Motivasi Mengikuti HMI</span>
            <p>{{ $pendaftaranKader->motivasi }}</p>
        </div>
    </section>

    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <h2>Verifikasi Pendaftaran</h2>
                <p>Perbarui status dan tambahkan catatan jika diperlukan.</p>
            </div>
        </div>

        <form
            action="{{ route('admin.pendaftaran-kader.update-status', $pendaftaranKader) }}"
            method="POST"
            class="verification-form"
        >
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="status">Status Pendaftaran</label>

                <select name="status" id="status" required>
                    @foreach ($statusList as $value => $label)
                        <option
                            value="{{ $value }}"
                            @selected(old('status', $pendaftaranKader->status) === $value)
                        >
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="catatan_admin">Catatan Administrator</label>

                <textarea
                    name="catatan_admin"
                    id="catatan_admin"
                    rows="5"
                    maxlength="3000"
                    placeholder="Tambahkan catatan atau alasan perubahan status..."
                >{{ old('catatan_admin', $pendaftaranKader->catatan_admin) }}</textarea>
            </div>

            <button type="submit" class="admin-button admin-button-primary">
                Simpan Perubahan
            </button>
        </form>
    </section>
@endsection
