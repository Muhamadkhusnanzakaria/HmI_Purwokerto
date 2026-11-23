
@extends('admin.layout.app')

@section('title', 'Manajemen Admin')

@section('content')
<div class="admin-page users-page">
    <div class="users-page-header">
        <div>
            <h1>Manajemen Pengguna</h1>
            <p>Kelola akun administrator, role, dan penugasan organisasi.</p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="users-btn users-btn-primary">
            + Tambah Admin
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="users-table-card">
        <div class="users-table-heading">
            <div>
                <h2>Daftar Administrator</h2>
                <p>{{ $users->total() }} akun terdaftar</p>
            </div>
        </div>

        <div class="users-table-wrap">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Status Akun</th>
                        <th>Role & Penugasan</th>
                        <th>Organisasi</th>
                        <th>Login Terakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="users-identity">
                                <strong>{{ $user->name }}</strong>
                                <span>{{ $user->email }}</span>
                            </td>

                            <td>
                                <span class="users-status users-status-{{ $user->status }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>

                            <td class="users-role-cell">
                                @forelse ($user->roles as $role)
                                    <div class="users-role-item">
                                        <strong>{{ $role->name }}</strong>

                                        <span class="users-assignment-status">
                                            Penugasan: {{ $role->pivot->status }}
                                        </span>

                                        @if (
                                            $role->pivot->status === 'active'
                                            && is_null($role->pivot->revoked_at)
                                            && $user->id !== auth()->id()
                                        )
                                            <form
                                                method="POST"
                                                action="{{ route('admin.users.roles.revoke', [
                                                    'user' => $user->id,
                                                    'role' => $role->id,
                                                ]) }}"
                                                onsubmit="return confirm('Yakin ingin mencabut role {{ $role->name }} dari {{ $user->name }}?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="users-btn users-btn-danger-outline">
                                                    Cabut Role
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @empty
                                    <span class="users-muted">Belum ada role</span>
                                @endforelse
                            </td>

                            <td class="users-organization-cell">
                                @forelse ($user->roles as $role)
                                    <div class="users-organization-item">
                                        @if ($role->pivot->organization_id)
                                            {{ $organizations[$role->pivot->organization_id] ?? 'Organisasi tidak ditemukan' }}
                                        @else
                                            Global
                                        @endif
                                    </div>
                                @empty
                                    <span class="users-muted">—</span>
                                @endforelse
                            </td>

                            <td class="users-last-login">
                                @if ($user->last_login_at)
                                    {{ $user->last_login_at }}
                                @else
                                    <span class="users-muted">Belum pernah login</span>
                                @endif
                            </td>

                            <td class="users-actions">
                                @if ($user->id === auth()->id())
                                    <span class="users-current-account">Akun yang sedang digunakan</span>
                                @else
                                    <a href="{{ route('admin.users.edit', $user->id) }}"
                                       class="users-btn users-btn-secondary">
                                        Edit Akun
                                    </a>

                                    @if ($user->status === 'suspended')
                                        <span class="users-warning">
                                            Ditangguhkan — perlu peninjauan khusus
                                        </span>
                                    @elseif (in_array($user->status, ['active', 'inactive'], true))
                                        <form
                                            method="POST"
                                            action="{{ route('admin.users.status', $user->id) }}"
                                            onsubmit="return confirm('Yakin ingin {{ $user->status === 'active' ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $user->name }}?');">
                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="hidden"
                                                name="status"
                                                value="{{ $user->status === 'active' ? 'inactive' : 'active' }}">

                                            <button type="submit"
                                                class="users-btn {{ $user->status === 'active' ? 'users-btn-danger-outline' : 'users-btn-primary-outline' }}">
                                                {{ $user->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @else
                                        <span class="users-warning">Status tidak dikenal</span>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="users-empty">
                                <strong>Belum ada akun administrator</strong>
                                <span>Akun yang dibuat akan muncul di daftar ini.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="users-pagination">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
