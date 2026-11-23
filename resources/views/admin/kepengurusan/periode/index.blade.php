@extends('admin.layout.app')

@section('title', 'Periode Kepengurusan')

@section('content')
<div class="news-page">

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="news-alert news-alert-success">
            <span>✓</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="news-alert news-alert-error">
            <span>!</span>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    {{-- Header --}}
    <div class="news-page-header">
        <div class="news-page-heading">
            <h2>Periode Kepengurusan</h2>
            <p>
                Kelola periode kepengurusan HMI, komisariat, dan organisasi terkait.
            </p>
        </div>

        <a href="{{ route('admin.kepengurusan.periode.create') }}"
           class="admin-button admin-button-primary">
            + Tambah Periode
        </a>
    </div>

    {{-- Daftar periode --}}
    <section class="news-card">

        <div class="news-card-header">
            <h3>Daftar Periode</h3>

            <span class="news-count">
                {{ $periods->total() }} Periode
            </span>
        </div>

        <div class="news-table-wrap">
            <table class="news-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Periode</th>
                        <th>Organisasi</th>
                        <th>Tanggal</th>
                        <th>Jumlah Pengurus</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($periods as $periode)
                        <tr>
                            <td>
                                {{ $periods->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $periode->name }}</strong>
                            </td>

                            <td>
                                {{ $periode->organization->name ?? '-' }}
                            </td>

                            <td>
                                {{ $periode->start_date?->format('d/m/Y') ?? '-' }}
                                <br>
                                <small>
                                    s.d.
                                    {{ $periode->end_date?->format('d/m/Y') ?? '-' }}
                                </small>
                            </td>

                            <td>
                                {{ $periode->members_count }} pengurus
                            </td>

                            <td>
                                @if ($periode->status === 'active')
                                    <span class="period-badge period-active">
                                        Aktif
                                    </span>
                                @elseif ($periode->status === 'archived')
                                    <span class="period-badge period-archived">
                                        Arsip
                                    </span>
                                @else
                                    <span class="period-badge period-draft">
                                        Draf
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="period-actions">
                                    <a href="{{ route('admin.kepengurusan.periode.edit', $periode) }}"
                                       class="admin-button admin-button-secondary">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.kepengurusan.periode.destroy', $periode) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus periode ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="admin-button admin-button-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="period-empty">
                                    <h3>Belum Ada Periode Kepengurusan</h3>

                                    <p>
                                        Tambahkan periode kepengurusan pertama
                                        untuk mulai mengelola data pengurus.
                                    </p>

                                    <a href="{{ route('admin.kepengurusan.periode.create') }}"
                                       class="admin-button admin-button-primary">
                                        + Tambah Periode
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($periods->hasPages())
            <div class="news-pagination">
                {{ $periods->links() }}
            </div>
        @endif

    </section>
</div>
@endsection
