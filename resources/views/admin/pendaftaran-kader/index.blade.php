@extends('admin.layout.app')

@section('title', 'Manajemen Pendaftaran Kader')
@section('page-heading', 'Pendaftaran Kader')

@section('content')
    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <h2>Manajemen Pendaftaran Kader</h2>
                <p>Kelola dan verifikasi pendaftaran calon kader HMI Cabang Purwokerto.</p>
            </div>
        </div>

        <div class="stats-grid">
            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-caption">TOTAL PENDAFTAR</span>
                </div>
                <div class="stat-number">{{ number_format($jumlah['total']) }}</div>
                <div class="stat-title">Seluruh Pendaftaran</div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-caption">MENUNGGU</span>
                </div>
                <div class="stat-number">{{ number_format($jumlah['menunggu_verifikasi']) }}</div>
                <div class="stat-title">Menunggu Verifikasi</div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-caption">DIPROSES</span>
                </div>
                <div class="stat-number">{{ number_format($jumlah['sedang_diverifikasi']) }}</div>
                <div class="stat-title">Sedang Diverifikasi</div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-caption">DITERIMA</span>
                </div>
                <div class="stat-number">{{ number_format($jumlah['diterima']) }}</div>
                <div class="stat-title">Pendaftaran Diterima</div>
            </article>
        </div>
    </section>

    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <h2>Daftar Pendaftar</h2>
                <p>Cari pendaftar atau filter berdasarkan status.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.pendaftaran-kader.index') }}"
              class="registration-filter">
            <div>
                <label for="search">Pencarian</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Nama, nomor pendaftaran, atau email"
                >
            </div>

            <div>
                <label for="status">Status Pendaftaran</label>
                <select id="status" name="status">
                    <option value="">Semua Status</option>
                    @foreach ($statusList as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="registration-filter-actions">
                <button type="submit" class="admin-button admin-button-primary">
                    Cari Data
                </button>

                <a href="{{ route('admin.pendaftaran-kader.index') }}"
                   class="admin-button admin-button-secondary">
                    Reset
                </a>
            </div>
        </form>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pendaftaran</th>
                        <th>Nama Lengkap</th>
                        <th>Perguruan Tinggi</th>
                        <th>Tanggal Masuk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pendaftaran as $index => $item)
                        <tr>
                            <td>{{ $pendaftaran->firstItem() + $index }}</td>
                            <td>{{ $item->nomor_pendaftaran }}</td>
                            <td>
                                <strong>{{ $item->nama_lengkap }}</strong>
                                <br>
                                <small>{{ $item->email }}</small>
                            </td>
                            <td>{{ $item->perguruan_tinggi }}</td>
                            <td>
                                {{ $item->created_at?->format('d M Y') ?? '-' }}
                            </td>
                            <td>
                                <span class="status-pill">
                                    {{ $statusList[$item->status] ?? str_replace('_', ' ', $item->status) }}
                                </span>
                            </td>
                            <td>
                                <a
                                    href="{{ route('admin.pendaftaran-kader.show', $item) }}"
                                    class="admin-button admin-button-primary"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="table-empty">
                                Belum ada data pendaftaran yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="registration-pagination">
            {{ $pendaftaran->links() }}
        </div>
    </section>
@endsection

