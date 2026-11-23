<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class UserAdminController extends Controller
{

    public function index(): View
    {
        $users = User::query()
            ->with([
                'roles' => function ($query) {
                    $query->withPivot([
                        'organization_id',
                        'status',
                        'assigned_at',
                        'revoked_at',
                    ]);
                },
            ])
            ->orderBy('name')
            ->paginate(15);

        $organizationIds = $users->getCollection()
            ->flatMap(fn($user) => $user->roles->pluck('pivot.organization_id'))
            ->filter()
            ->unique();

        $organizations = Organization::query()
            ->whereIn('id', $organizationIds)
            ->pluck('name', 'id');

        return view('admin.users.index', compact(
            'users',
            'organizations'
        ));
    }


    public function create(): View
    {
        $roles = Role::query()
            ->whereIn('code', [
                'admin_hmi',
                'admin_kahmi',
                'admin_komisariat',
            ])
            ->orderBy('id')
            ->get();

        $organizations = Organization::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('admin.users.create', compact(
            'roles',
            'organizations'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:254',
                'unique:users,email',
            ],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
            'role_code' => [
                'required',
                Rule::in([
                    'admin_hmi',
                    'admin_kahmi',
                    'admin_komisariat',
                ]),
            ],
            'organization_id' => [
                'nullable',
                'integer',
                'exists:organizations,id',
            ],
        ]);

        $role = Role::where('code', $validated['role_code'])->firstOrFail();

        $organizationId = $validated['organization_id'] ?? null;

        if ($validated['role_code'] === 'admin_hmi') {
            $organizationId = Organization::query()
                ->where('slug', 'hmi-cabang-purwokerto')
                ->where('status', 'active')
                ->value('id');

            if (! $organizationId) {
                throw ValidationException::withMessages([
                    'role_code' => 'Organisasi HMI Cabang Purwokerto belum tersedia atau tidak aktif.',
                ]);
            }
        }

        if (
            in_array($validated['role_code'], [
                'admin_kahmi',
                'admin_komisariat',
            ], true)
        ) {
            throw ValidationException::withMessages([
                'role_code' => 'Penugasan Admin KAHMI dan Admin Komisariat belum tersedia pada formulir ini. Data organisasi terkait perlu disiapkan terlebih dahulu.',
            ]);
        }

        $currentUserId = $request->user()->id;

        DB::transaction(function () use (
            $validated,
            $role,
            $organizationId,
            $currentUserId
        ) {
            $user = new User();
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->password = $validated['password'];
            $user->status = 'active';
            $user->save();

            DB::table('user_role_assignments')->insert([
                'user_id' => $user->id,
                'role_id' => $role->id,
                'organization_id' => $organizationId,
                'status' => 'active',
                'assigned_by' => $currentUserId,
                'assigned_at' => now(),
                'revoked_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun admin berhasil dibuat.');
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        if ($request->user()->id === $user->id) {
            return back()->withErrors([
                'status' => 'Anda tidak dapat mengubah status akun sendiri.',
            ]);
        }

        if ($user->status === 'suspended') {
            return back()->withErrors([
                'status' => 'Akun yang ditangguhkan harus ditinjau melalui prosedur khusus.',
            ]);
        }

        if ($user->status === $validated['status']) {
            return back()->with(
                'success',
                'Status akun tidak berubah karena sudah sesuai.'
            );
        }

        if ($validated['status'] === 'inactive') {
            $isLastActiveSuperAdmin = DB::table('user_role_assignments as ura')
                ->join('roles as r', 'r.id', '=', 'ura.role_id')
                ->join('users as u', 'u.id', '=', 'ura.user_id')
                ->where('r.code', 'super_admin')
                ->where('ura.status', 'active')
                ->whereNull('ura.revoked_at')
                ->where('u.status', 'active')
                ->where('u.id', '<>', $user->id)
                ->doesntExist();

            $targetIsSuperAdmin = $user->roles()
                ->where('roles.code', 'super_admin')
                ->wherePivot('status', 'active')
                ->wherePivotNull('revoked_at')
                ->exists();

            if ($targetIsSuperAdmin && $isLastActiveSuperAdmin) {
                return back()->withErrors([
                    'status' => 'Akun ini merupakan Super Admin aktif terakhir dan tidak boleh dinonaktifkan.',
                ]);
            }
        }

        $user->status = $validated['status'];
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                $validated['status'] === 'active'
                    ? 'Akun berhasil diaktifkan.'
                    : 'Akun berhasil dinonaktifkan.'
            );
    }


    public function revokeRole(
        Request $request,
        User $user,
        Role $role
    ): RedirectResponse {
        if ($request->user()->id === $user->id) {
            return back()->withErrors([
                'role' => 'Anda tidak dapat mencabut role dari akun sendiri.',
            ]);
        }

        $assignment = DB::table('user_role_assignments')
            ->where('user_id', $user->id)
            ->where('role_id', $role->id)
            ->where('status', 'active')
            ->whereNull('revoked_at')
            ->first();

        if (! $assignment) {
            return back()->withErrors([
                'role' => 'Penugasan role aktif tidak ditemukan.',
            ]);
        }

        // Lindungi Super Admin aktif terakhir.
        if ($role->code === 'super_admin') {
            $activeSuperAdmins = DB::table('user_role_assignments as ura')
                ->join('users as u', 'u.id', '=', 'ura.user_id')
                ->where('ura.role_id', $role->id)
                ->where('ura.status', 'active')
                ->whereNull('ura.revoked_at')
                ->where('u.status', 'active')
                ->count();

            if ($activeSuperAdmins <= 1) {
                return back()->withErrors([
                    'role' => 'Role Super Admin tidak dapat dicabut dari Super Admin aktif terakhir.',
                ]);
            }
        }

        // Pastikan akun masih memiliki role aktif lain setelah pencabutan.
        $otherActiveRoles = DB::table('user_role_assignments')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->whereNull('revoked_at')
            ->where('id', '<>', $assignment->id)
            ->exists();

        if (! $otherActiveRoles) {
            return back()->withErrors([
                'role' => 'Role ini tidak dapat dicabut karena merupakan satu-satunya role aktif akun tersebut. Nonaktifkan akun jika aksesnya memang perlu dihentikan.',
            ]);
        }

        DB::table('user_role_assignments')
            ->where('id', $assignment->id)
            ->update([
                'status' => 'revoked',
                'revoked_at' => now(),
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Penugasan role berhasil dicabut.');
    }
    public function edit(User $user): View
    {
        $isSuperAdmin = $user->roles()
            ->where('roles.code', 'super_admin')
            ->wherePivot('status', 'active')
            ->wherePivotNull('revoked_at')
            ->exists();

        if ($isSuperAdmin && $user->id !== auth()->id()) {
            abort(403, 'Data akun Super Admin lain tidak dapat diedit melalui formulir ini.');
        }

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $isSuperAdmin = $user->roles()
            ->where('roles.code', 'super_admin')
            ->wherePivot('status', 'active')
            ->wherePivotNull('revoked_at')
            ->exists();

        if ($isSuperAdmin && $user->id !== $request->user()->id) {
            abort(403, 'Data akun Super Admin lain tidak dapat diedit melalui formulir ini.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:254',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data akun admin berhasil diperbarui.');
    }
}
