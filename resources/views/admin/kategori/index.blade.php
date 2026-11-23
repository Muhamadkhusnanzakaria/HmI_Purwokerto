@extends('admin.layout.app')

@section('title', 'Kategori Berita')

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

    @if ($errors->any())
        <div class="news-alert news-alert-error">
            <span>!</span>
            <div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Header halaman --}}
    <div class="news-page-header">
        <div class="news-page-heading">
            <h2>Kategori Berita</h2>
            <p>
                Kelola kategori berita HMI Cabang Purwokerto Digital Hub.
            </p>
        </div>

        <a href="{{ route('admin.kategori.create') }}"
            class="admin-button admin-button-primary">
            + Tambah Kategori
        </a>
    </div>

    {{-- Daftar kategori --}}
    <section class="news-card">

        <div class="news-card-header">
            <h3>Daftar Kategori</h3>

            <span class="news-count">
                {{ $categories->total() }} Kategori
            </span>
        </div>

        <div class="news-table-wrap">
            <table class="news-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Jumlah Berita</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $category->name }}</strong>
                            </td>

                            <td>
                                <code>{{ $category->slug }}</code>
                            </td>

                            <td>
                                {{ $category->articles_count }} berita
                            </td>

                            <td>
                                <div class="category-table-actions">

                                    <a
                                        href="{{ route('admin.kategori.edit', $category) }}"
                                        class="admin-button admin-button-secondary"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.kategori.destroy', $category) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="admin-button admin-button-danger"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="category-empty">
                                    <h3>Belum Ada Kategori</h3>
                                    <p>
                                        Belum ada kategori berita yang tersedia.
                                        Silakan tambahkan kategori pertama.
                                    </p>

                                    <a
                                        href="{{ route('admin.kategori.create') }}"
                                        class="admin-button admin-button-primary"
                                    >
                                        + Tambah Kategori
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($categories->hasPages())
            <div class="news-pagination">
                {{ $categories->links() }}
            </div>
        @endif

    </section>
</div>
@endsection
