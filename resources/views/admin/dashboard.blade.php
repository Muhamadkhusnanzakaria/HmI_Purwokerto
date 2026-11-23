@extends('admin.layout.app')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard')

@section('content')
    <section class="welcome-panel">
        <div class="welcome-copy">
            <span class="welcome-label">PUSAT KENDALI WEBSITE</span>

            <h2>Selamat datang, {{ auth()->user()->name ?? 'Administrator' }}!</h2>

            <p>
                Pantau aktivitas dan kelola informasi HMI Cabang Purwokerto
                melalui satu panel administrasi.
            </p>
        </div>

        <div class="welcome-decoration" aria-hidden="true">
            <span>H</span>
        </div>
    </section>

    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <h2>Ringkasan Website</h2>
                <p>Jumlah data yang tersimpan di database saat ini.</p>
            </div>
        </div>

        <div class="stats-grid">
            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-icon green">♙</span>
                    <span class="stat-caption">KADER</span>
                </div>
                <div class="stat-number">{{ number_format($stats['pendaftaran']) }}</div>
                <div class="stat-title">Pendaftaran Kader</div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-icon gold">✉</span>
                    <span class="stat-caption">PESAN</span>
                </div>
                <div class="stat-number">{{ number_format($stats['pesan_kontak']) }}</div>
                <div class="stat-title">Pesan Kontak</div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-icon blue">▤</span>
                    <span class="stat-caption">PUBLIKASI</span>
                </div>
                <div class="stat-number">{{ number_format($stats['berita']) }}</div>
                <div class="stat-title">Berita & Artikel</div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-icon purple">▦</span>
                    <span class="stat-caption">KEGIATAN</span>
                </div>
                <div class="stat-number">{{ number_format($stats['agenda']) }}</div>
                <div class="stat-title">Agenda Kegiatan</div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-icon orange">▧</span>
                    <span class="stat-caption">DOKUMENTASI</span>
                </div>
                <div class="stat-number">{{ number_format($stats['galeri']) }}</div>
                <div class="stat-title">Galeri</div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-icon teal">⌂</span>
                    <span class="stat-caption">ORGANISASI</span>
                </div>
                <div class="stat-number">{{ number_format($stats['komisariat']) }}</div>
                <div class="stat-title">Komisariat</div>
            </article>
        </div>
    </section>

    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <h2>Pendaftaran Kader Terbaru</h2>
                <p>Lima pendaftaran terakhir yang masuk ke sistem.</p>
            </div>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No. Pendaftaran</th>
                        <th>Nama Lengkap</th>
                        <th>Tanggal Masuk</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pendaftaranTerbaru as $item)
                        <tr>
                            <td>{{ $item->nomor_pendaftaran }}</td>
                            <td>{{ $item->nama_lengkap }}</td>
                            <td>
                                {{ $item->created_at
                                    ? \Illuminate\Support\Carbon::parse($item->created_at)->format('d M Y')
                                    : '-' }}
                            </td>
                            <td>
                                <span class="status-pill">
                                    {{ str_replace('_', ' ', $item->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="table-empty">
                                Belum ada data pendaftaran kader.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <h2>Pesan Kontak Terbaru</h2>
                <p>Pesan yang dikirimkan pengunjung melalui halaman kontak.</p>
            </div>
        </div>

        <div class="message-list">
            @forelse ($pesanTerbaru as $pesan)
                <article class="message-item">
                    <div class="message-avatar">
                        {{ strtoupper(substr($pesan->nama, 0, 1)) }}
                    </div>

                    <div class="message-content">
                        <div class="message-heading">
                            <strong>{{ $pesan->nama }}</strong>
                            <span>
                                {{ $pesan->created_at
                                    ? \Illuminate\Support\Carbon::parse($pesan->created_at)->format('d M Y')
                                    : '-' }}
                            </span>
                        </div>

                        <div class="message-email">{{ $pesan->email }}</div>

                        <p>
                            {{ \Illuminate\Support\Str::limit($pesan->pesan, 140) }}
                        </p>
                    </div>

                    <span class="status-pill">
                        {{ $pesan->status ?? 'baru' }}
                    </span>
                </article>
            @empty
                <div class="table-empty">
                    Belum ada pesan kontak.
                </div>
            @endforelse
        </div>
    </section>

    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <h2>Informasi Sistem</h2>
                <p>Ringkasan akun dan akses administrasi.</p>
            </div>
        </div>

        <div class="system-info-grid">
            <div class="system-info-card">
                <span class="system-info-label">Pengguna Terdaftar</span>
                <strong>{{ number_format($stats['pengguna']) }}</strong>
                <p>Jumlah akun pada tabel pengguna.</p>
            </div>

            <div class="system-info-card">
                <span class="system-info-label">Akun yang Digunakan</span>
                <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                <p>{{ auth()->user()->email ?? '-' }}</p>
            </div>
        </div>
    </section>
@endsection
