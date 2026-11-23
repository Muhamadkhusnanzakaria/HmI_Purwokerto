@extends('admin.layout.app')

@section('title', 'Penugasan Admin Komisariat')

@section('content')
<div class="news-page">

    @if (session('success'))
    <div class="news-alert news-alert-success">
        <span>✓</span>
        <div>{{ session('success') }}</div>
    </div>
    @endif

    @if ($errors->any())
    <div class="news-alert">
        <div>
            @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
            @endforeach
        </div>
    </div>
    @endif

    <div class="news-page-header">
        <div class="news-page-heading">
            <h2>Penugasan Admin Komisariat</h2>
            <p>
                Kelola pengguna yang bertanggung jawab atas setiap komisariat.
            </p>
        </div>

        <a href="{{ route('admin.commissariate-assignments.create') }}"
            class="admin-button admin-button-primary">
            + Tugaskan Admin
        </a>
    </div>

    <section class="news-card">
        <div class="news-card-header">
            <h3>Riwayat Penugasan</h3>
            <span class="news-count">
                {{ $assignments->total() }} Penugasan
            </span>
        </div>

        <div class="news-table-wrap">
            <table class="news-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Komisariat</th>
                        <th>Nama Admin</th>
                        <th>Email</th>
                        <th>Tanggal Penugasan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($assignments as $assignment)
                    <tr>
                        <td>{{ $assignments->firstItem() + $loop->index }}</td>
                        <td><strong>{{ $assignment->commissariate_name }}</strong></td>
                        <td>{{ $assignment->admin_name }}</td>
                        <td>{{ $assignment->admin_email }}</td>
                        <td>
                            {{ $assignment->assigned_at
                                    ? \Carbon\Carbon::parse($assignment->assigned_at)->format('d M Y H:i')
                                    : '-' }}
                        </td>
                        <td>
                            @if ($assignment->status === 'active')
                            <span class="news-status news-status-published">Aktif</span>
                            @else
                            <span class="news-status news-status-draft">Dicabut</span>
                            @endif
                        </td>

                        <td class="news-action-cell">
                            @if ($assignment->status === 'active')
                            <form
                                action="{{ route('admin.commissariate-assignments.destroy', $assignment->id) }}"
                                method="POST"
                                onsubmit="return confirm('Cabut penugasan admin ini? Riwayat penugasan akan tetap tersimpan.')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="news-delete-button">
                                    Cabut Admin
                                </button>
                            </form>
                            @else
                            <form
                                action="{{ route('admin.commissariate-assignments.destroy', $assignment->id) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus permanen riwayat penugasan ini? Tindakan ini tidak dapat dibatalkan.')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="news-delete-button">
                                    Hapus Riwayat
                                </button>
                            </form>
                            @endif
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="news-empty">
                            <strong>Belum ada penugasan admin.</strong>
                            <p>Gunakan tombol Tugaskan Admin untuk memulai.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="news-pagination">
            {{ $assignments->links() }}
        </div>
    </section>
</div>
@endsection
