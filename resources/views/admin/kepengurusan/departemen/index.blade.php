@extends('admin.layout.app')

@section('content')
<div class="admin-page department-page">

    {{-- HEADER HALAMAN --}}
    <div class="department-header">
        <div class="department-header-content">
            <span class="department-eyebrow">MANAJEMEN ORGANISASI</span>

            <h1>Manajemen Departemen</h1>

            <p>
                Kelola departemen dan keanggotaan dalam setiap periode
                kepengurusan HMI Cabang Purwokerto.
            </p>
        </div>

        <a href="{{ route('admin.kepengurusan.departemen.create') }}"
            class="department-button department-button-primary">
            <span class="department-plus">+</span>
            Tambah Departemen
        </a>
    </div>

    {{-- NOTIFIKASI BERHASIL --}}
    @if (session('success'))
        <div class="department-alert department-alert-success">
            <span class="department-alert-icon">✓</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if ($errors->any())
        <div class="department-alert department-alert-danger">
            <div>
                <strong>Data belum dapat disimpan.</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- KARTU RINGKASAN --}}
    <div class="department-summary">

        <div class="department-summary-card">
            <div class="department-summary-icon">
                <span>▤</span>
            </div>

            <div class="department-summary-content">
                <span class="department-summary-label">
                    Total Departemen
                </span>

                <strong>{{ $departments->total() }}</strong>

                <small>
                    Seluruh periode kepengurusan
                </small>
            </div>
        </div>

        <div class="department-summary-card">
            <div class="department-summary-icon">
                <span>♙</span>
            </div>

            <div class="department-summary-content">
                <span class="department-summary-label">
                    Anggota Departemen
                </span>

                <strong>{{ $departments->sum('members_count') }}</strong>

                <small>
                    Anggota pada halaman ini
                </small>
            </div>
        </div>

    </div>

    {{-- DAFTAR DEPARTEMEN --}}
    <div class="department-card">

        <div class="department-card-header">
            <div>
                <h2>Daftar Departemen</h2>

                <p>
                    Informasi departemen berdasarkan periode kepengurusan.
                </p>
            </div>

            <span class="department-count">
                {{ $departments->total() }} departemen
            </span>
        </div>

        @if ($departments->isEmpty())

            {{-- KONDISI KOSONG --}}
            <div class="department-empty-state">

                <div class="department-empty-icon">
                    ▤
                </div>

                <h3>Belum Ada Departemen</h3>

                <p>
                    Belum ada departemen yang terdaftar.
                    Tambahkan departemen pertama untuk mulai menyusun
                    struktur organisasi.
                </p>

                <a href="{{ route('admin.kepengurusan.departemen.create') }}"
                    class="department-button department-button-primary">
                    <span class="department-plus">+</span>
                    Tambah Departemen Pertama
                </a>

            </div>

        @else

            {{-- TABEL DEPARTEMEN --}}
            <div class="department-table-wrapper">

                <table class="department-table">

                    <thead>
                        <tr>
                            <th class="department-column-number">No.</th>
                            <th>Nama Departemen</th>
                            <th>Periode Kepengurusan</th>
                            <th>Jumlah Anggota</th>
                            <th>Urutan</th>
                            <th class="department-column-action">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($departments as $department)

                            <tr>
                                {{-- NOMOR --}}
                                <td>
                                    {{ $departments->firstItem() + $loop->index }}
                                </td>

                                {{-- NAMA DEPARTEMEN --}}
                                <td>
                                    <div class="department-name-wrapper">

                                        <div class="department-row-icon">
                                            ▤
                                        </div>

                                        <div class="department-name-content">
                                            <strong>
                                                {{ $department->name }}
                                            </strong>

                                            @if ($department->description)
                                                <small>
                                                    {{ \Illuminate\Support\Str::limit($department->description, 90) }}
                                                </small>
                                            @endif
                                        </div>

                                    </div>
                                </td>

                                {{-- PERIODE --}}
                                <td>
                                    <span class="department-period">
                                        {{ $department->period->name ?? 'Periode tidak tersedia' }}
                                    </span>
                                </td>

                                {{-- JUMLAH ANGGOTA --}}
                                <td>
                                    <span class="department-member-number">
                                        {{ $department->members_count }}
                                    </span>

                                    <span class="department-member-label">
                                        anggota
                                    </span>
                                </td>

                                {{-- URUTAN --}}
                                <td>
                                    <span class="department-order">
                                        {{ $department->sort_order }}
                                    </span>
                                </td>

                                {{-- AKSI --}}
                                <td>
                                    <div class="department-actions">

                                        <a href="{{ route('admin.kepengurusan.departemen.edit', $department) }}"
                                            class="department-action-edit">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.kepengurusan.departemen.destroy', $department) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus departemen ini? Anggota yang terhubung tidak akan dihapus, tetapi hubungan departemennya akan dilepas.')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="department-action-delete">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if ($departments->hasPages())
                <div class="department-pagination">
                    {{ $departments->links() }}
                </div>
            @endif

        @endif

    </div>

    {{-- INFORMASI TAMBAHAN --}}
    <div class="department-information">
        <span class="department-information-icon">ⓘ</span>

        <p>
            Pengelolaan departemen dilakukan berdasarkan periode
            kepengurusan. Pastikan periode yang dipilih sesuai sebelum
            menambahkan anggota.
        </p>
    </div>

</div>
@endsection
