<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CommissariateAdminAssignmentController extends Controller
{
    public function index()
    {
        $assignments = DB::table('commissariate_admin_assignments as caa')
            ->join('commissariates as c', 'c.id', '=', 'caa.commissariate_id')
            ->join('organizations as o', 'o.id', '=', 'c.organization_id')
            ->join('users as u', 'u.id', '=', 'caa.user_id')
            ->select(
                'caa.id',
                'caa.status',
                'caa.assigned_at',
                'caa.revoked_at',
                'o.name as commissariate_name',
                'u.name as admin_name',
                'u.email as admin_email'
            )
            ->orderByDesc('caa.id')
            ->paginate(10);

        return view(
            'admin.commissariate-assignments.index',
            compact('assignments')
        );
    }

    public function create()
    {
        $commissariates = DB::table('commissariates as c')
            ->join('organizations as o', 'o.id', '=', 'c.organization_id')
            ->where('o.type', 'komisariat')
            ->where('o.status', 'active')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('commissariate_admin_assignments as caa')
                    ->whereColumn('caa.commissariate_id', 'c.id')
                    ->where('caa.status', 'active');
            })
            ->select('c.id', 'o.name')
            ->orderBy('o.name')
            ->get();

        $users = DB::table('users as u')
            ->where('u.status', 'active')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('commissariate_admin_assignments as caa')
                    ->whereColumn('caa.user_id', 'u.id')
                    ->where('caa.status', 'active');
            })
            ->orderBy('u.name')
            ->select('u.id', 'u.name', 'u.email')
            ->get();

        return view(
            'admin.commissariate-assignments.create',
            compact('commissariates', 'users')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'commissariate_id' => [
                'required',
                'integer',
                'exists:commissariates,id',
            ],
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $commissariate = DB::table('commissariates as c')
                ->join('organizations as o', 'o.id', '=', 'c.organization_id')
                ->where('c.id', $validated['commissariate_id'])
                ->where('o.type', 'komisariat')
                ->where('o.status', 'active')
                ->select('c.id', 'c.organization_id', 'o.name')
                ->lockForUpdate()
                ->first();

            if (! $commissariate) {
                throw ValidationException::withMessages([
                    'commissariate_id' => 'Komisariat tidak ditemukan atau tidak aktif.',
                ]);
            }

            $user = DB::table('users')
                ->where('id', $validated['user_id'])
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (! $user) {
                throw ValidationException::withMessages([
                    'user_id' => 'Pengguna tidak ditemukan atau tidak aktif.',
                ]);
            }

            $alreadyAssigned = DB::table('commissariate_admin_assignments')
                ->where(function ($query) use ($validated) {
                    $query->where('commissariate_id', $validated['commissariate_id'])
                        ->orWhere('user_id', $validated['user_id']);
                })
                ->where('status', 'active')
                ->exists();

            if ($alreadyAssigned) {
                throw ValidationException::withMessages([
                    'user_id' => 'Komisariat sudah memiliki admin aktif atau pengguna sudah ditugaskan ke komisariat lain.',
                ]);
            }

            $role = DB::table('roles')
                ->where('code', 'admin_komisariat')
                ->first();

            if (! $role) {
                throw ValidationException::withMessages([
                    'user_id' => 'Role admin_komisariat tidak ditemukan.',
                ]);
            }

            $now = now();

            DB::table('commissariate_admin_assignments')->insert([
                'commissariate_id' => $commissariate->id,
                'user_id' => $user->id,
                'assigned_by' => $request->user()->id,
                'status' => 'active',
                'assigned_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $existingRole = DB::table('user_role_assignments')
                ->where('user_id', $user->id)
                ->where('role_id', $role->id)
                ->where('organization_id', $commissariate->organization_id)
                ->first();

            if ($existingRole) {
                DB::table('user_role_assignments')
                    ->where('id', $existingRole->id)
                    ->update([
                        'status' => 'active',
                        'assigned_by' => $request->user()->id,
                        'assigned_at' => $now,
                        'revoked_at' => null,
                        'updated_at' => $now,
                    ]);
            } else {
                DB::table('user_role_assignments')->insert([
                    'user_id' => $user->id,
                    'role_id' => $role->id,
                    'organization_id' => $commissariate->organization_id,
                    'status' => 'active',
                    'assigned_by' => $request->user()->id,
                    'assigned_at' => $now,
                    'revoked_at' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        return redirect()
            ->route('admin.commissariate-assignments.index')
            ->with('success', 'Admin komisariat berhasil ditugaskan.');
    }


    public function destroy(string $id)
    {
        $assignment = DB::table('commissariate_admin_assignments')
            ->where('id', $id)
            ->first();

        abort_unless($assignment, 404);

        // Jika masih aktif, lakukan pencabutan seperti sebelumnya.
        if ($assignment->status === 'active') {
            DB::transaction(function () use ($assignment) {
                $now = now();

                DB::table('commissariate_admin_assignments')
                    ->where('id', $assignment->id)
                    ->where('status', 'active')
                    ->update([
                        'status' => 'revoked',
                        'revoked_at' => $now,
                        'updated_at' => $now,
                    ]);

                $organizationId = DB::table('commissariates')
                    ->where('id', $assignment->commissariate_id)
                    ->value('organization_id');

                $roleId = DB::table('roles')
                    ->where('code', 'admin_komisariat')
                    ->value('id');

                if ($organizationId && $roleId) {
                    DB::table('user_role_assignments')
                        ->where('user_id', $assignment->user_id)
                        ->where('role_id', $roleId)
                        ->where('organization_id', $organizationId)
                        ->where('status', 'active')
                        ->update([
                            'status' => 'revoked',
                            'revoked_at' => $now,
                            'updated_at' => $now,
                        ]);
                }
            });

            return redirect()
                ->route('admin.commissariate-assignments.index')
                ->with('success', 'Penugasan admin berhasil dicabut.');
        }

        // Hanya riwayat yang sudah dicabut yang boleh dihapus.
        abort_unless($assignment->status === 'revoked', 403);

        DB::table('commissariate_admin_assignments')
            ->where('id', $assignment->id)
            ->where('status', 'revoked')
            ->delete();

        return redirect()
            ->route('admin.commissariate-assignments.index')
            ->with('success', 'Riwayat penugasan berhasil dihapus.');
    }
}
