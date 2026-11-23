@extends('admin.layout.app')

@section('title', 'Pesan Kontak')

@section('content')
<div class="admin-page-header">
    <div>
        <h1>Pesan Kontak</h1>
        <p>Kelola pesan yang dikirim melalui formulir kontak website.</p>
    </div>
</div>

@if (session('success'))
<div class="admin-alert">
    {{ session('success') }}
</div>
@endif

<div class="admin-stats-grid">
    <div class="admin-stat-card">
        <span>Total Pesan</span>
        <strong>{{ $jumlah['total'] }}</strong>
    </div>

    <div class="admin-stat-card">
        <span>Belum Dibaca</span>
        <strong>{{ $jumlah['baru'] }}</strong>
    </div>

    <div class="admin-stat-card">
        <span>Sudah Dibaca</span>
        <strong>{{ $jumlah['dibaca'] }}</strong>
    </div>

    <div class="admin-stat-card">
        <span>Ditindaklanjuti</span>
        <strong>{{ $jumlah['ditindaklanjuti'] }}</strong>
    </div>
</div>

<div class="admin-card">
    <form method="GET"
        action="{{ route('admin.pesan-kontak.index') }}"
        class="registration-filter">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama, email, atau WhatsApp...">

        <select name="status">
            <option value="">Semua Status</option>

            @foreach ($statusList as $value => $label)
            <option
                value="{{ $value }}"
                @selected(request('status')===$value)>
                {{ $label }}
            </option>
            @endforeach
        </select>

        <button type="submit" class="admin-button">
            Cari
        </button>

        <a
            href="{{ route('admin.pesan-kontak.index') }}"
            class="admin-button admin-button-secondary">
            Reset
        </a>
    </form>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Pengirim</th>
                    <th>Kontak</th>
                    <th>Pesan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pesanKontak as $pesan)
                <tr>
                    <td>
                        <strong>{{ $pesan->nama }}</strong>
                    </td>

                    <td>
                        <div>{{ $pesan->email }}</div>
                        <small>{{ $pesan->whatsapp ?: '-' }}</small>
                    </td>

                    <td>
                        {{ \Illuminate\Support\Str::limit($pesan->pesan, 65) }}
                    </td>

                    <td>
                        {{ $pesan->created_at?->format('d M Y, H:i') ?? '-' }}
                    </td>

                    <td>
                        <span class="admin-status-badge status-{{ $pesan->status }}">
                            {{ $statusList[$pesan->status] ?? $pesan->status }}
                        </span>
                    </td>


                    <td>
                        <div class="contact-action-buttons">
                            <a
                                href="{{ route('admin.pesan-kontak.show', $pesan) }}"
                                class="admin-button admin-button-small">
                                Lihat Detail
                            </a>

                            <form
                                action="{{ route('admin.pesan-kontak.destroy', $pesan) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus pesan dari {{ addslashes($pesan->nama) }}? Pesan yang dihapus tidak dapat dikembalikan.');">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="admin-button admin-button-small admin-button-danger">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="admin-empty-state">
                        <strong>Belum ada pesan kontak.</strong>
                        <p>Pesan dari pengunjung akan muncul di halaman ini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-pagination">
        {{ $pesanKontak->links() }}
    </div>
</div>
@endsection
