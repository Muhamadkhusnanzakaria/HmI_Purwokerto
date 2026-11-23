@extends('admin.layout.app')

@section('title', 'Manajemen Anggota Pengurus')

@section('content')
<div class="news-page">

    {{-- NOTIFIKASI --}}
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

    {{-- HEADER --}}
    <div class="news-page-header">
        <div class="news-page-heading">
            <h2>Manajemen Anggota Pengurus</h2>
            <p>Kelola data pengurus berdasarkan periode, organisasi, dan departemen.</p>
        </div>

        <a href="{{ route('admin.kepengurusan.pengurus.create') }}"
           class="admin-button admin-button-primary">
            + Tambah Pengurus
        </a>
    </div>

    <section class="news-card">

        {{-- JUDUL TABEL --}}
        <div class="news-card-header">
            <h3>Daftar Pengurus</h3>
            <span class="news-count">{{ $members->total() }} Pengurus</span>
        </div>

        {{-- FILTER PERIODE --}}
        <form method="GET"
              action="{{ route('admin.kepengurusan.pengurus.index') }}"
              class="period-filter-form">

            <div class="news-form-group">
                <label for="periode">Filter Periode</label>

                <select name="periode" id="periode">
                    <option value="">Semua Periode</option>

                    @foreach ($periods as $periode)
                        <option
                            value="{{ $periode->id }}"
                            {{ request('periode') == $periode->id ? 'selected' : '' }}
                        >
                            {{ $periode->name }}
                            — {{ $periode->organization->name ?? 'Organisasi tidak diketahui' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="admin-button admin-button-primary">
                Terapkan
            </button>

            <a href="{{ route('admin.kepengurusan.pengurus.index') }}"
               class="admin-button admin-button-secondary">
                Reset
            </a>
        </form>

        {{-- TABEL PENGURUS --}}
        <div class="news-table-wrap">
            <table class="news-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengurus</th>
                        <th>Jabatan</th>
                        <th>Departemen</th>
                        <th>Periode</th>
                        <th>Urutan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($members as $member)
                        <tr>
                            {{-- NOMOR --}}
                            <td>{{ $members->firstItem() + $loop->index }}</td>

                            {{-- PROFIL --}}
                            <td>
                                <div class="member-table-profile">
                                    @if ($member->photo)
                                        <img
                                            src="{{ asset('storage/' . $member->photo->path) }}"
                                            alt="{{ $member->photo->alt_text ?: $member->name }}"
                                            class="member-table-photo"
                                        >
                                    @else
                                        <div class="member-table-photo-placeholder">
                                            {{ strtoupper(substr($member->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <strong>{{ $member->name }}</strong>

                                        @if ($member->student_id)
                                            <small>NIM: {{ $member->student_id }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- JABATAN --}}
                            <td>{{ $member->position }}</td>

                            {{-- DEPARTEMEN --}}
                            <td>
                                @if ($member->department)
                                    <span class="member-department-badge">
                                        {{ $member->department->name }}
                                    </span>
                                @else
                                    <span class="member-department-empty">—</span>
                                @endif
                            </td>

                            {{-- PERIODE --}}
                            <td>
                                <strong>{{ $member->period->name ?? '-' }}</strong>
                                <br>
                                <small>
                                    {{ $member->period->organization->name ?? '-' }}
                                </small>
                            </td>

                            {{-- URUTAN --}}
                            <td>{{ $member->sort_order }}</td>

                            {{-- AKSI --}}
                            <td>
                                <div class="period-actions">
                                    <a
                                        href="{{ route('admin.kepengurusan.pengurus.edit', $member) }}"
                                        class="admin-button admin-button-secondary">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.kepengurusan.pengurus.destroy', $member) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data pengurus ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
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
                                    <h3>Belum Ada Data Pengurus</h3>
                                    <p>
                                        Tambahkan anggota pengurus untuk mulai
                                        mengelola struktur organisasi.
                                    </p>

                                    <a
                                        href="{{ route('admin.kepengurusan.pengurus.create') }}"
                                        class="admin-button admin-button-primary">
                                        + Tambah Pengurus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($members->hasPages())
            <div class="news-pagination">
                {{ $members->links() }}
            </div>
        @endif

    </section>
</div>
@endsection
