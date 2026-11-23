@extends('admin.layout.app')

@section('title', 'Manajemen Berita')

@section('content')
@php
$isCommissariateAdmin = auth()->user()
->roles()
->where('roles.code', 'admin_komisariat')
->wherePivot('status', 'active')
->wherePivotNull('revoked_at')
->exists();

$newsRoute = $isCommissariateAdmin
? 'admin.commissariate.berita.'
: 'admin.berita.';
@endphp
<div class="news-page">

    {{-- Notifikasi sukses --}}
    @if (session('success'))
    <div class="news-alert news-alert-success">
        <span>✓</span>
        <div>{{ session('success') }}</div>
    </div>
    @endif

    {{-- Header halaman --}}
    <div class="news-page-header">
        <div class="news-page-heading">
            <h2>Manajemen Berita & Artikel</h2>
            <p>
                Kelola berita dan artikel HMI Cabang Purwokerto Digital Hub.
            </p>
        </div>

        <a href="{{ route($newsRoute . 'create') }}"
            class="admin-button admin-button-primary">
            + Tambah Berita
        </a>
    </div>

    {{-- Kartu filter --}}
    <section class="news-card">

        <div class="news-card-header">
            <h3>Daftar Berita</h3>

            <span class="news-count">
                {{ $totalArticles ?? 0 }} Artikel
            </span>
        </div>

        <form method="GET"
            action="{{ route($newsRoute . 'index') }}"
            class="news-filter">

            <div class="news-form-group">
                <label for="search">Cari Berita</label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Masukkan judul berita...">
            </div>

            <div class="news-form-group">
                <label for="category_id">Kategori</label>

                <select id="category_id" name="category_id">
                    <option value="">Semua Kategori</option>

                    @foreach (($categories ?? collect()) as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected(request('category_id')==$category->id)
                        >
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="news-form-group">
                <label for="status">Status</label>

                <select id="status" name="status">
                    <option value="">Semua Status</option>

                    @foreach (($statuses ?? collect()) as $status)
                    <option
                        value="{{ $status }}"
                        @selected(request('status')==$status)>
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="news-filter-actions">
                <button type="submit"
                    class="admin-button admin-button-primary">
                    Cari
                </button>

                <a href="{{ route($newsRoute . 'index') }}"
                    class="admin-button admin-button-secondary">
                    Reset
                </a>
            </div>

        </form>
    </section>

    {{-- Tabel berita --}}
    <section class="news-card">

        <div class="news-table-wrap">
            <table class="news-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Judul Berita</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse (($articles ?? collect()) as $article)
                    <tr>
                        {{-- Nomor --}}
                        <td>
                            {{ $articles->firstItem() + $loop->index }}
                        </td>

                        {{-- Thumbnail --}}
                        <td>
                            @if ($article->featuredImage && $article->featuredImage->path)
                            <img
                                src="{{ asset('storage/' . $article->featuredImage->path) }}"
                                alt="{{ $article->featuredImage->alt_text ?: $article->title }}"
                                class="news-thumbnail"
                                loading="lazy">
                            @else
                            <div class="news-thumbnail-placeholder">
                                Tidak ada gambar
                            </div>
                            @endif
                        </td>

                        {{-- Judul dan ringkasan --}}
                        <td>
                            <strong class="news-title">
                                {{ $article->title }}
                            </strong>

                            @if ($article->excerpt)
                            <div class="news-excerpt">
                                {{ \Illuminate\Support\Str::limit($article->excerpt, 90) }}
                            </div>
                            @endif
                        </td>

                        {{-- Kategori --}}
                        <td>
                            {{ $article->category?->name ?? 'Tanpa kategori' }}
                        </td>

                        {{-- Penulis --}}
                        <td>
                            {{ $article->author?->name ?? 'Tidak diketahui' }}
                        </td>


                        {{-- Status --}}
                        <td>
                            @php
                            $statusLabels = [
                            'draft' => 'Draft',
                            'pending_review' => 'Menunggu Persetujuan',
                            'revision_requested' => 'Perlu Revisi',
                            'published' => 'Published',
                            'rejected' => 'Ditolak',
                            'archived' => 'Diarsipkan',
                            ];

                            $statusLabel = $statusLabels[$article->status]
                            ?? ucfirst(str_replace('_', ' ', $article->status));

                            $statusClass = match ($article->status) {
                            'published' => 'news-status-published',
                            'pending_review' => 'news-status-pending',
                            'revision_requested' => 'news-status-revision',
                            'rejected' => 'news-status-rejected',
                            default => 'news-status-draft',
                            };
                            @endphp

                            <span class="news-status {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>


                        {{-- Tanggal --}}
                        <td>
                            {{ $article->created_at?->format('d M Y') ?? '-' }}
                        </td>

                        {{-- Aksi --}}
                        <td class="news-action-cell">
                            <div class="news-action-group">

                                {{-- Edit berita --}}
                                <a
                                    href="{{ route($newsRoute . 'edit', $article->id) }}"
                                    class="news-action-button">
                                    Edit
                                </a>


                                {{-- Aksi publikasi --}}
                                @if (!$isCommissariateAdmin)
                                <form
                                    action="{{ route($newsRoute . 'update-status', $article->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('{{ $article->status === 'published' ? 'Tarik publikasi berita ini?' : 'Terbitkan berita ini sekarang?' }}');">
                                    @csrf
                                    @method('PUT')

                                    @if ($article->status === 'published')
                                    <input type="hidden" name="status" value="draft">

                                    <button type="submit" class="news-unpublish-button">
                                        Tarik Publikasi
                                    </button>
                                    @elseif ($article->status === 'draft')
                                    <input type="hidden" name="status" value="published">

                                    <button type="submit" class="news-publish-button">
                                        Terbitkan
                                    </button>
                                    @endif
                                </form>
                                @elseif (in_array($article->status, ['draft', 'revision_requested'], true))
                                <form
                                    action="{{ route($newsRoute . 'update-status', $article->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Kirim berita ini untuk ditinjau HMI Cabang?');">
                                    @csrf
                                    @method('PUT')

                                    <input type="hidden" name="status" value="pending_review">

                                    <button type="submit" class="news-publish-button">
                                        Kirim untuk Ditinjau
                                    </button>
                                </form>
                                @endif


                                {{-- Hapus berita --}}
                                <form
                                    action="{{ route($newsRoute . 'destroy', $article->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus berita ini? Berita akan dipindahkan ke data terhapus.');">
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
                        <td colspan="8" class="news-empty">
                            <strong>Belum ada berita.</strong>
                            <p>
                                Berita yang tersedia akan muncul di tabel ini.
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if (isset($articles) && method_exists($articles, 'links'))
        <div class="news-pagination">
            {{ $articles->links() }}
        </div>
        @endif

    </section>

</div>
@endsection
