@extends('admin.layout.app')

@section('title', 'Manajemen Komisariat')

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
            <h2>Manajemen Komisariat</h2>
            <p>
                Kelola data komisariat di bawah HMI Cabang Purwokerto.
            </p>
        </div>

        <a href="{{ route('admin.commissariates.create') }}"
            class="admin-button admin-button-primary">
            + Tambah Komisariat
        </a>
    </div>

    <section class="news-card">
        <div class="news-card-header">
            <h3>Daftar Komisariat</h3>
            <span class="news-count">
                {{ $commissariates->total() }} Komisariat
            </span>
        </div>

        <div class="news-table-wrap">
            <table class="news-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Komisariat</th>
                        <th>Foto</th>
                        <th>Perguruan Tinggi</th>
                        <th>Fakultas</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($commissariates as $commissariate)
                    <tr>
                        <td>
                            {{ $commissariates->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <strong>
                                {{ $commissariate->organization_name }}
                            </strong>
                        </td>
                        <td>
                            @if (!empty($commissariate->photo))
                            <img
                                src="{{ asset('storage/' . $commissariate->photo) }}"
                                alt="Foto {{ $commissariate->organization_name }}"
                                width="64"
                                height="64"
                                style="object-fit: cover; border-radius: 8px;">
                            @else
                            <span>Belum ada foto</span>
                            @endif
                        </td>

                        <td>{{ $commissariate->university ?: '-' }}</td>
                        <td>{{ $commissariate->faculty ?: '-' }}</td>
                        <td>{{ $commissariate->email ?: '-' }}</td>

                        <td class="news-action-cell">
                            <div class="news-action-group">
                                <a
                                    href="{{ route('admin.commissariates.edit', $commissariate->id) }}"
                                    class="news-action-button">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.commissariates.destroy', $commissariate->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data komisariat ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="news-delete-button">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="news-empty">
                            <strong>Belum ada data komisariat.</strong>
                            <p>Gunakan tombol Tambah Komisariat untuk memasukkan data pertama.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($commissariates, 'links'))
        <div class="news-pagination">
            {{ $commissariates->links() }}
        </div>
        @endif
    </section>
</div>
@endsection
