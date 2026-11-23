<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CommissariateAdminController extends Controller
{
    public function index()
    {
        $commissariates = DB::table('commissariates')
            ->join(
                'organizations',
                'organizations.id',
                '=',
                'commissariates.organization_id'
            )
            ->select(
                'commissariates.*',
                'organizations.name as organization_name'
            )
            ->orderBy('organizations.name')
            ->paginate(10);

        return view(
            'admin.commissariates.index',
            compact('commissariates')
        );
    }



    public function create()
    {
        return view('admin.commissariates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('organizations', 'slug')],
            'university' => ['nullable', 'string', 'max:180'],
            'faculty' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'history' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'max:30'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'established_at' => ['nullable', 'date'],
        ]);


        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('komisariat', 'public')
            : null;


        $cabang = DB::table('organizations')
            ->where('type', 'cabang')
            ->where('slug', 'hmi-cabang-purwokerto')
            ->first();

        if (! $cabang) {
            return back()->withInput()->withErrors([
                'name' => 'Organisasi HMI Cabang Purwokerto tidak ditemukan.',
            ]);
        }

        DB::transaction(function () use ($validated, $cabang, $photoPath) {
            $organizationId = DB::table('organizations')->insertGetId([
                'parent_id' => $cabang->id,
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'type' => 'komisariat',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('commissariates')->insert([
                'organization_id' => $organizationId,
                'photo' => $photoPath,
                'university' => $validated['university'] ?? null,
                'faculty' => $validated['faculty'] ?? null,
                'description' => $validated['description'] ?? null,
                'history' => $validated['history'] ?? null,
                'address' => $validated['address'] ?? null,
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'instagram_url' => $validated['instagram_url'] ?? null,
                'website_url' => $validated['website_url'] ?? null,
                'established_at' => $validated['established_at'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.commissariates.index')
            ->with('success', 'Komisariat berhasil ditambahkan.');
    }



    public function edit(string $id)
    {
        $commissariate = DB::table('commissariates')
            ->join(
                'organizations',
                'organizations.id',
                '=',
                'commissariates.organization_id'
            )
            ->select(
                'commissariates.*',
                'organizations.name as organization_name',
                'organizations.slug as organization_slug'
            )
            ->where('commissariates.id', $id)
            ->first();

        abort_unless($commissariate, 404);

        $organization = (object) [
            'name' => $commissariate->organization_name,
            'slug' => $commissariate->organization_slug,
        ];

        return view(
            'admin.commissariates.edit',
            compact('commissariate', 'organization')
        );
    }



    public function update(Request $request, string $id)
    {
        $commissariate = DB::table('commissariates')
            ->where('id', $id)
            ->first();

        abort_unless($commissariate, 404);

        $organization = DB::table('organizations')
            ->where('id', $commissariate->organization_id)
            ->first();

        abort_unless($organization, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => [
                'required',
                'string',
                'max:180',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                \Illuminate\Validation\Rule::unique('organizations', 'slug')
                    ->ignore($organization->id),
            ],
            'university' => ['nullable', 'string', 'max:180'],
            'faculty' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'history' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'max:30'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'established_at' => ['nullable', 'date'],
        ]);

        DB::transaction(function () use (
            $validated,
            $commissariate,
            $organization
        ) {
            DB::table('organizations')
                ->where('id', $organization->id)
                ->update([
                    'name' => $validated['name'],
                    'slug' => $validated['slug'],
                    'updated_at' => now(),
                ]);

            DB::table('commissariates')
                ->where('id', $commissariate->id)
                ->update([
                    'university' => $validated['university'] ?? null,
                    'faculty' => $validated['faculty'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'history' => $validated['history'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'instagram_url' => $validated['instagram_url'] ?? null,
                    'website_url' => $validated['website_url'] ?? null,
                    'established_at' => $validated['established_at'] ?? null,
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('admin.commissariates.index')
            ->with('success', 'Data komisariat berhasil diperbarui.');
    }




    public function destroy(string $id)
    {
        $commissariate = DB::table('commissariates')
            ->where('id', $id)
            ->first();

        abort_unless($commissariate, 404);

        $organizationId = $commissariate->organization_id;

        $hasAssignments = DB::table('commissariate_admin_assignments')
            ->where('commissariate_id', $id)
            ->exists();

        $hasRegistrations = DB::table('commissariate_admin_registrations')
            ->where('commissariate_id', $id)
            ->exists();

        if ($hasAssignments || $hasRegistrations) {
            return back()->withErrors([
                'delete' => 'Komisariat tidak dapat dihapus karena masih memiliki riwayat penugasan atau pendaftaran admin.',
            ]);
        }

        try {
            DB::transaction(function () use ($id, $organizationId) {
                // Pastikan organisasi memang komisariat.
                $organization = DB::table('organizations')
                    ->where('id', $organizationId)
                    ->where('type', 'komisariat')
                    ->lockForUpdate()
                    ->first();

                abort_unless($organization, 404);

                // Hapus penugasan role yang sudah dicabut.
                DB::table('user_role_assignments')
                    ->where('organization_id', $organizationId)
                    ->where('status', 'revoked')
                    ->delete();

                // Hapus aset media milik organisasi hanya jika
                // tidak sedang digunakan oleh tabel lain.
                $mediaAssets = DB::table('media_assets')
                    ->where('organization_id', $organizationId)
                    ->get();

                foreach ($mediaAssets as $media) {
                    $usedByOtherTable =
                        DB::table('alumni_profiles')
                        ->where('photo_media_id', $media->id)->exists()
                        || DB::table('articles')
                        ->where('featured_image_id', $media->id)->exists()
                        || DB::table('events')
                        ->where('featured_image_id', $media->id)->exists()
                        || DB::table('gallery_items')
                        ->where('media_asset_id', $media->id)->exists()
                        || DB::table('leadership_members')
                        ->where('photo_media_id', $media->id)->exists()
                        || DB::table('organization_documents')
                        ->where('media_asset_id', $media->id)->exists()
                        || DB::table('organization_profiles')
                        ->where('cover_media_id', $media->id)
                        ->orWhere('logo_media_id', $media->id)
                        ->exists();

                    if ($usedByOtherTable) {
                        throw new \RuntimeException(
                            'Aset media masih digunakan oleh data lain. Penghapusan dibatalkan.'
                        );
                    }

                    DB::table('media_assets')
                        ->where('id', $media->id)
                        ->delete();
                }

                // Hapus data komisariat.
                DB::table('commissariates')
                    ->where('id', $id)
                    ->delete();

                // Hapus organisasi paling akhir.
                DB::table('organizations')
                    ->where('id', $organizationId)
                    ->where('type', 'komisariat')
                    ->delete();
            });
        } catch (\Illuminate\Database\QueryException $e) {
            report($e);

            return back()->withErrors([
                'delete' => 'Komisariat belum dapat dihapus karena masih memiliki relasi data. Tidak ada perubahan transaksi yang disimpan.',
            ]);
        } catch (\RuntimeException $e) {
            return back()->withErrors([
                'delete' => $e->getMessage(),
            ]);
        }

        return redirect()
            ->route('admin.commissariates.index')
            ->with('success', 'Data komisariat berhasil dihapus.');
    }
}
