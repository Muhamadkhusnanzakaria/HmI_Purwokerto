<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CommissariateDashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // Cari komisariat yang benar-benar ditugaskan
        // kepada pengguna yang sedang login.
        $commissariate = DB::table('commissariate_admin_assignments as caa')
            ->join('commissariates as c', 'c.id', '=', 'caa.commissariate_id')
            ->join('organizations as o', 'o.id', '=', 'c.organization_id')
            ->join('user_role_assignments as ura', function ($join) {
                $join->on('ura.user_id', '=', 'caa.user_id')
                    ->on('ura.organization_id', '=', 'o.id');
            })
            ->join('roles as r', 'r.id', '=', 'ura.role_id')
            ->where('caa.user_id', $userId)
            ->where('caa.status', 'active')
            ->where('ura.status', 'active')
            ->whereNull('ura.revoked_at')
            ->where('r.code', 'admin_komisariat')
            ->where('o.type', 'komisariat')
            ->where('o.status', 'active')
            ->select(
                'c.id as commissariate_id',
                'c.organization_id',
                'o.name',
                'o.slug',
                'c.university',
                'c.faculty',
                'c.description'
            )
            ->first();

        // Tolak akses jika tidak memiliki penugasan aktif yang sesuai.
        abort_unless($commissariate, 403,
            'Anda tidak memiliki penugasan admin komisariat yang aktif.'
        );

        // Hitung konten hanya jika tabel memiliki kolom
        // yang dapat membatasi data ke organisasi ini.
        $stats = [
            'berita' => $this->countScopedTable(
                'articles',
                $commissariate->organization_id,
                $commissariate->commissariate_id
            ),
            'agenda' => $this->countScopedTable(
                'events',
                $commissariate->organization_id,
                $commissariate->commissariate_id
            ),
            'galeri' => $this->countScopedTable(
                'galleries',
                $commissariate->organization_id,
                $commissariate->commissariate_id
            ),
        ];

        return view('admin.commissariate-dashboard', [
            'commissariate' => $commissariate,
            'stats' => $stats,
        ]);
    }

    private function countScopedTable(
        string $table,
        int $organizationId,
        int $commissariateId
    ): int {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        if (Schema::hasColumn($table, 'organization_id')) {
            return DB::table($table)
                ->where('organization_id', $organizationId)
                ->count();
        }

        if (Schema::hasColumn($table, 'commissariate_id')) {
            return DB::table($table)
                ->where('commissariate_id', $commissariateId)
                ->count();
        }

        // Jangan menghitung data global yang belum bisa dibatasi.
        return 0;
    }
}
