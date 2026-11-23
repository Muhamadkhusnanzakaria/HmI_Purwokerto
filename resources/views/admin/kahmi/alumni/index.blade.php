@extends('admin.layout.app')

@section('content')
<div class="alumni-page">

    <div class="alumni-heading">
        <h2>Daftar Alumni</h2>
        <span class="profile-count">
            {{ $alumni->total() }} Profil
        </span>
    </div>

    @if (session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="error-message">
        <strong>Data belum berhasil diproses:</strong>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="GET"
        action="{{ route('admin.kahmi.alumni.index') }}"
        class="alumni-filter">

        <div class="filter-field">
            <label for="search">Cari Nama Alumni</label>
            <input
                type="text"
                id="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Masukkan nama alumni...">
        </div>

        <div class="filter-field">
            <label for="status">Status Profil</label>
            <select id="status" name="status">
                <option value="">Semua Status</option>
                <option value="draft"
                    @selected(request('status')==='draft' )>
                    Draf
                </option>
                <option value="active"
                    @selected(request('status')==='active' )>
                    Aktif
                </option>
                <option value="inactive"
                    @selected(request('status')==='inactive' )>
                    Nonaktif
                </option>
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn-search">Cari</button>
            <a href="{{ route('admin.kahmi.alumni.index') }}"
                class="btn-reset">Reset</a>
            <a href="{{ route('admin.kahmi.alumni.create') }}"
                class="btn-add">+ Tambah Alumni</a>
        </div>
    </form>


    <div class="alumni-table-wrapper">
        <table class="alumni-table">
            <thead>
                <tr>
                    <th class="col-no">No.</th>
                    <th>Alumni</th>
                    <th>Jabatan/Profesi</th>
                    <th>Tahun Kaderisasi</th>
                    <th>Visibilitas</th>
                    <th>Status</th>
                    <th class="col-action">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($alumni as $profile)
                <tr>
                    <td class="col-no">
                        {{ $alumni->firstItem() + $loop->index }}
                    </td>

                    <td>
                        <div class="alumni-identity">
                            @if ($profile->photo && $profile->photo->path)
                            <img
                                class="alumni-avatar"
                                src="{{ \Illuminate\Support\Facades\Storage::disk($profile->photo->disk ?: 'public')->url($profile->photo->path) }}"
                                alt="Foto {{ $profile->full_name }}">
                            @else
                            <div class="alumni-avatar avatar-placeholder">
                                {{ strtoupper(substr($profile->full_name, 0, 1)) }}
                            </div>
                            @endif

                            <div class="alumni-info">
                                <strong>{{ $profile->full_name }}</strong>

                                @if ($profile->current_organization)
                                <span>{{ $profile->current_organization }}</span>
                                @else
                                <span>Alumni KAHMI</span>
                                @endif
                            </div>
                        </div>
                    </td>

                    <td>
                        {{ $profile->profession ?: '-' }}
                    </td>

                    <td>
                        {{ $profile->graduation_year ?? '-' }}
                    </td>

                    <td>
                        <span class="visibility-badge visibility-{{ $profile->visibility }}">
                            @switch($profile->visibility)
                            @case('public')
                            Publik
                            @break
                            @case('members_only')
                            Anggota
                            @break
                            @default
                            Privat
                            @endswitch
                        </span>
                    </td>

                    <td>
                        <span class="status-badge status-{{ $profile->status }}">
                            @switch($profile->status)
                            @case('draft')
                            Draf
                            @break
                            @case('active')
                            Aktif
                            @break
                            @default
                            Nonaktif
                            @endswitch
                        </span>

                        @if ($profile->visibility === 'public')
                        <small class="consent-note">
                            {{ $profile->consent_to_publish_at
                                    ? 'Persetujuan tercatat'
                                    : 'Belum ada persetujuan' }}
                        </small>
                        @endif
                    </td>

                    <td class="col-action">
                        <div class="alumni-actions">

                            @if ($profile->status !== 'active')
                            <form
                                method="POST"
                                action="{{ route('admin.kahmi.alumni.activate', $profile->id) }}"
                                onsubmit="return confirm('Aktifkan profil alumni ini?');">
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="btn-action btn-edit">
                                    Aktifkan
                                </button>
                            </form>
                            @endif

                            <a
                                href="{{ route('admin.kahmi.alumni.edit', $profile->id) }}"
                                class="btn-action btn-edit">
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.kahmi.alumni.destroy', $profile->id) }}"
                                onsubmit="return confirm('Yakin ingin menghapus profil {{ addslashes($profile->full_name) }}?');">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn-action btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-row">
                        Belum ada data alumni.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $alumni->links() }}
    </div>


    <div class="pagination-wrapper">
        {{ $alumni->links() }}
    </div>

</div>

<style>
    .alumni-page {
        width: 100%;
        min-width: 0;
        color: #17352c;
    }

    .alumni-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
    }

    .alumni-heading h2 {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
    }

    .profile-count {
        padding: 7px 13px;
        border-radius: 30px;
        background: #e7f5ee;
        color: #087b55;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .alumni-filter {
        display: grid;
        grid-template-columns: minmax(180px, 1.2fr) minmax(160px, .8fr) auto;
        gap: 16px;
        align-items: end;
        margin-bottom: 22px;
    }

    .filter-field {
        min-width: 0;
    }

    .filter-field label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .filter-field input,
    .filter-field select {
        width: 100%;
        min-width: 0;
        height: 43px;
        padding: 0 12px;
        border: 1px solid #d8e3dd;
        border-radius: 9px;
        background: #fff;
        color: #17352c;
        font: inherit;
        font-size: 13px;
        box-sizing: border-box;
    }

    .filter-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .filter-actions a,
    .filter-actions button {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        padding: 0 14px;
        border: 1px solid #dce7e1;
        border-radius: 8px;
        background: #fff;
        color: #17352c;
        text-decoration: none;
        font: inherit;
        font-size: 13px;
        cursor: pointer;
        white-space: nowrap;
        box-sizing: border-box;
    }

    .filter-actions .btn-search,
    .filter-actions .btn-add {
        background: #087f5b;
        border-color: #087f5b;
        color: #fff;
    }

    .success-message,
    .error-message {
        margin-bottom: 18px;
        padding: 13px 16px;
        border-radius: 8px;
        font-size: 13px;
    }

    .success-message {
        background: #e7f5ee;
        color: #08734f;
    }

    .error-message {
        background: #fff0ef;
        color: #a42c2c;
    }

    .error-message ul {
        margin-bottom: 0;
    }


    .alumni-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e5ebe7;
        border-radius: 12px;
        background: #fff;
    }

    .alumni-table {
        width: 100%;
        min-width: 850px;
        border-collapse: separate;
        border-spacing: 0;
        color: #19372e;
        font-size: 12px;
    }

    .alumni-table thead th {
        padding: 20px 16px;
        background: #f7f9f8;
        color: #40544b;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #e3e9e5;
    }

    .alumni-table tbody td {
        padding: 20px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #e5ebe7;
    }

    .alumni-table tbody tr:last-child td {
        border-bottom: none;
    }

    .alumni-table tbody tr:hover {
        background: #fcfdfc;
    }

    .col-no {
        width: 44px;
        text-align: center !important;
    }

    .col-action {
        width: 150px;
        white-space: nowrap;
    }

    .alumni-identity {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 190px;
    }

    .alumni-avatar {
        display: block;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #e6ece8;
    }

    .avatar-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e5f4ec;
        color: #087f5b;
        font-size: 17px;
        font-weight: 700;
    }

    .alumni-info {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 0;
    }

    .alumni-info strong {
        color: #173b30;
        font-size: 12px;
        font-weight: 700;
    }

    .alumni-info span {
        color: #77877e;
        font-size: 11px;
    }

    .visibility-badge,
    .status-badge {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 8px;
        background: #f0f3f1;
        color: #53645b;
        font-size: 11px;
        white-space: nowrap;
    }

    .visibility-public {
        background: #e7f5ee;
        color: #087b55;
    }

    .visibility-members_only {
        background: #eaf1ff;
        color: #315ea8;
    }

    .visibility-private {
        background: #f0f3f1;
        color: #68766e;
    }

    .status-active {
        background: #e5f5eb;
        color: #087b50;
    }

    .status-draft {
        background: #fff2d8;
        color: #946300;
    }

    .status-inactive {
        background: #ffeded;
        color: #b63838;
    }

    .consent-note {
        display: block;
        margin-top: 7px;
        color: #78877f;
        font-size: 10px;
        white-space: nowrap;
    }

    .alumni-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .alumni-actions form {
        display: inline-flex;
        margin: 0;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 52px;
        height: 40px;
        padding: 0 13px;
        border: 1px solid #dfe7e2;
        border-radius: 9px;
        background: #fff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-edit {
        color: #183c30;
    }

    .btn-edit:hover {
        background: #f0f7f3;
        border-color: #b9d8c8;
    }

    .btn-delete {
        border-color: #ffc7c7;
        background: #fff2f2;
        color: #c52f36;
    }

    .btn-delete:hover {
        background: #ffe5e5;
    }

    .empty-row {
        padding: 30px !important;
        color: #77877e;
        text-align: center;
    }

    @media (max-width: 768px) {
        .alumni-table {
            min-width: 850px;
        }

        .alumni-table thead th,
        .alumni-table tbody td {
            padding: 15px 12px;
        }
    }

    @media (max-width: 560px) {
        .alumni-filter {
            grid-template-columns: 1fr;
        }

        .filter-actions {
            grid-column: auto;
        }

        .filter-actions a,
        .filter-actions button {
            flex: 1;
        }
    }
</style>
@endsection
