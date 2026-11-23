<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\GalleryItem;
use App\Models\MediaAsset;
use Illuminate\Support\Facades\Storage;

class GalleryAdminController extends Controller
{
    private function isCommissariateAdmin(): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->roles()
            ->where('roles.code', 'admin_komisariat')
            ->wherePivot('status', 'active')
            ->wherePivotNull('revoked_at')
            ->exists();
    }

    private function currentOrganizationId(): int
    {
        $user = auth()->user();

        abort_unless($user, 401);

        if ($this->isCommissariateAdmin()) {
            $organizationId = DB::table('commissariate_admin_assignments as caa')
                ->join(
                    'commissariates as c',
                    'c.id',
                    '=',
                    'caa.commissariate_id'
                )
                ->join('organizations as o', 'o.id', '=', 'c.organization_id')
                ->join('user_role_assignments as ura', function ($join) {
                    $join->on('ura.user_id', '=', 'caa.user_id')
                        ->on('ura.organization_id', '=', 'o.id');
                })
                ->join('roles as r', 'r.id', '=', 'ura.role_id')
                ->where('caa.user_id', $user->id)
                ->where('caa.status', 'active')
                ->where('ura.status', 'active')
                ->whereNull('ura.revoked_at')
                ->where('r.code', 'admin_komisariat')
                ->where('o.type', 'komisariat')
                ->where('o.status', 'active')
                ->value('o.id');

            abort_unless(
                $organizationId,
                403,
                'Anda tidak memiliki penugasan komisariat yang aktif.'
            );

            return (int) $organizationId;
        }

        abort_unless(
            $user->roles()
                ->whereIn('roles.code', ['super_admin', 'admin_hmi'])
                ->wherePivot('status', 'active')
                ->wherePivotNull('revoked_at')
                ->exists(),
            403,
            'Anda tidak memiliki akses pengelolaan galeri.'
        );

        return 1;
    }

    private function indexRouteName(): string
    {
        return $this->isCommissariateAdmin()
            ? 'admin.commissariates.galeri.index'
            : 'admin.galeri.index';
    }

    public function index(Request $request)
    {
        $organizationId = $this->currentOrganizationId();

        $query = Gallery::query()
            ->where('organization_id', $organizationId)
            ->with(['organization', 'items.mediaAsset', 'creator'])
            ->withCount('items');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }

        if ($request->filled('category')) {
            $query->where(
                'category',
                $request->input('category')
            );
        }

        $galleries = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $totalGalleries = Gallery::where(
            'organization_id',
            $organizationId
        )->count();

        return view('admin.galeri.index', compact(
            'galleries',
            'totalGalleries'
        ));
    }



    public function publish(int $gallery)
    {
        // Hanya Super Admin yang boleh menerbitkan album.
        abort_if(
            $this->isCommissariateAdmin(),
            403,
            'Admin komisariat tidak dapat menerbitkan album secara langsung.'
        );

        $organizationId = $this->currentOrganizationId();

        $album = Gallery::query()
            ->where('organization_id', $organizationId)
            ->findOrFail($gallery);

        $album->status = 'published';
        $album->published_at = now();
        $album->save();

        return redirect()
            ->route($this->indexRouteName())
            ->with('success', 'Album berhasil dipublikasikan.');
    }



    public function create()
    {
        $this->currentOrganizationId();

        return view('admin.galeri.create');
    }

    public function edit(int $gallery)
    {
        $organizationId = $this->currentOrganizationId();

        $album = Gallery::query()
            ->where('organization_id', $organizationId)
            ->with(['items.mediaAsset'])
            ->findOrFail($gallery);

        return view('admin.galeri.edit', compact('album'));
    }


    public function update(Request $request, int $gallery)
    {
        $organizationId = $this->currentOrganizationId();

        $album = Gallery::query()
            ->where('organization_id', $organizationId)
            ->with('items.mediaAsset')
            ->findOrFail($gallery);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category' => [
                'required',
                Rule::in(['perkaderan', 'organisasi', 'pengabdian', 'diskusi']),
            ],
            'event_date' => ['nullable', 'date'],
            'status' => [
                'required',
                Rule::in(['draft', 'published', 'archived']),
            ],
            'photos' => ['nullable', 'array', 'max:30'],
            'photos.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
            'delete_photos' => ['nullable', 'array'],
            'delete_photos.*' => ['integer', 'distinct'],
        ]);

        $deleteIds = collect($validated['delete_photos'] ?? [])
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values();

        // Hanya foto milik album ini yang boleh dihapus.
        $itemsToDelete = $album->items()
            ->whereIn('id', $deleteIds)
            ->with('mediaAsset')
            ->get();

        $newPhotos = $request->file('photos', []);

        $remainingCount = $album->items()->count()
            - $itemsToDelete->count();

        if ($remainingCount + count($newPhotos) > 30) {
            return back()
                ->withErrors([
                    'photos' => 'Jumlah foto dalam satu album maksimal 30.',
                ])
                ->withInput();
        }

        $uploadedPaths = [];
        $pathsToDelete = [];

        try {
            DB::transaction(function () use (
                $album,
                $validated,
                $itemsToDelete,
                $newPhotos,
                &$uploadedPaths,
                &$pathsToDelete
            ) {
                $album->title = $validated['title'];
                $album->description = $validated['description'] ?? null;
                $album->category = $validated['category'];
                $album->event_date = $validated['event_date'] ?? null;
                $album->status = $validated['status'];

                if ($album->status === 'published') {
                    $album->published_at ??= now();
                } else {
                    $album->published_at = null;
                }

                $album->save();

                foreach ($itemsToDelete as $item) {
                    $asset = $item->mediaAsset;

                    $item->delete();

                    if (! $asset) {
                        continue;
                    }

                    // Jangan hapus file jika masih dipakai artikel
                    // atau album lain.
                    $usedByArticles = $asset->articles()->exists();

                    $usedByOtherGalleries = GalleryItem::query()
                        ->where('media_asset_id', $asset->id)
                        ->exists();

                    if (! $usedByArticles && ! $usedByOtherGalleries) {
                        $pathsToDelete[] = [
                            'disk' => $asset->disk,
                            'path' => $asset->path,
                        ];

                        $asset->delete();
                    }
                }

                foreach ($newPhotos as $photo) {
                    $path = $photo->store('galeri', 'public');

                    if (! $path) {
                        throw new \RuntimeException(
                            'Gagal menyimpan salah satu foto.'
                        );
                    }

                    $uploadedPaths[] = [
                        'disk' => 'public',
                        'path' => $path,
                    ];

                    $asset = MediaAsset::create([
                        'organization_id' => $album->organization_id,
                        'uploaded_by' => auth()->id(),
                        'disk' => 'public',
                        'path' => $path,
                        'original_name' => $photo->getClientOriginalName(),
                        'mime_type' => $photo->getMimeType(),
                        'size_bytes' => $photo->getSize(),
                    ]);

                    $album->items()->create([
                        'media_asset_id' => $asset->id,
                        'sort_order' => $album->items()->max('sort_order') + 1,
                    ]);
                }
            });

            // Hapus file setelah transaksi database berhasil.
            foreach ($pathsToDelete as $file) {
                \Illuminate\Support\Facades\Storage::disk($file['disk'])
                    ->delete($file['path']);
            }
        } catch (\Throwable $e) {
            // Bersihkan file baru jika proses database gagal.
            foreach ($uploadedPaths as $file) {
                \Illuminate\Support\Facades\Storage::disk($file['disk'])
                    ->delete($file['path']);
            }

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'general' => 'Perubahan album gagal disimpan. Periksa log aplikasi jika masalah berlanjut.',
                ]);
        }

        return redirect()
            ->route($this->indexRouteName())
            ->with('success', 'Album berhasil diperbarui.');
    }



    public function store(Request $request)
    {
        $isKomisariat = $this->isCommissariateAdmin();

        $allowedStatuses = $isKomisariat
            ? ['draft', 'pending_review']
            : ['draft', 'published', 'archived'];

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category' => [
                'required',
                Rule::in([
                    'perkaderan',
                    'organisasi',
                    'pengabdian',
                    'diskusi',
                ]),
            ],
            'event_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in($allowedStatuses)],
            'photos' => ['nullable', 'array', 'max:30'],
            'photos.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ]);

        $organizationId = $this->currentOrganizationId();

        if (!$organizationId) {
            abort(403, 'Organisasi tidak ditemukan atau tidak aktif.');
        }

        $slugBase = Str::slug($validated['title']);

        if ($slugBase === '') {
            $slugBase = 'album';
        }

        $slug = $slugBase;
        $counter = 1;

        while (
            Gallery::where('organization_id', $organizationId)
            ->where('slug', $slug)
            ->exists()
        ) {
            $slug = $slugBase . '-' . $counter++;
        }

        $uploadedPaths = [];

        try {
            DB::transaction(function () use (
                $validated,
                $organizationId,
                $slug,
                $request,
                &$uploadedPaths
            ) {
                $status = $validated['status'];

                $gallery = Gallery::create([
                    'organization_id' => $organizationId,
                    'created_by' => $request->user()->id,
                    'title' => $validated['title'],
                    'slug' => $slug,
                    'description' => $validated['description'] ?? null,
                    'category' => $validated['category'],
                    'event_date' => $validated['event_date'] ?? null,
                    'status' => $status,
                    'published_at' => $status === 'published'
                        ? now()
                        : null,
                ]);

                foreach ($request->file('photos', []) as $index => $photo) {
                    $path = $photo->store('galeri', 'public');

                    if (!$path) {
                        throw new \RuntimeException(
                            'Foto gagal disimpan ke penyimpanan.'
                        );
                    }

                    $uploadedPaths[] = $path;

                    $asset = MediaAsset::create([
                        'organization_id' => $organizationId,
                        'uploaded_by' => $request->user()->id,
                        'disk' => 'public',
                        'path' => $path,
                        'original_name' => $photo->getClientOriginalName(),
                        'mime_type' => $photo->getMimeType(),
                        'size_bytes' => $photo->getSize(),
                        'alt_text' => $validated['title'],
                    ]);

                    GalleryItem::create([
                        'gallery_id' => $gallery->id,
                        'media_asset_id' => $asset->id,
                        'caption' => null,
                        'sort_order' => $index,
                    ]);
                }
            });
        } catch (\Throwable $exception) {
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            report($exception);

            return back()
                ->withInput($request->except('photos'))
                ->withErrors([
                    'photos' => 'Album gagal disimpan. Periksa log Laravel untuk detail kesalahan.',
                ]);
        }

        return redirect()
            ->route($this->indexRouteName())
            ->with('success', 'Album dan foto dokumentasi berhasil disimpan.');
    }

    public function destroy(int $gallery)
    {
        $organizationId = $this->currentOrganizationId();

        $album = Gallery::query()
            ->where('organization_id', $organizationId)
            ->with('items.mediaAsset')
            ->findOrFail($gallery);

        $filesToDelete = [];

        DB::transaction(function () use ($album, &$filesToDelete) {
            foreach ($album->items as $item) {
                $asset = $item->mediaAsset;

                $item->delete();

                if (! $asset) {
                    continue;
                }

                $usedByArticles = $asset->articles()->exists();

                $usedElsewhere = GalleryItem::query()
                    ->where('media_asset_id', $asset->id)
                    ->exists();

                if (! $usedByArticles && ! $usedElsewhere) {
                    $filesToDelete[] = [
                        'disk' => $asset->disk ?: 'public',
                        'path' => $asset->path,
                    ];

                    $asset->delete();
                }
            }

            $album->delete();
        });

        foreach ($filesToDelete as $file) {
            Storage::disk($file['disk'])->delete($file['path']);
        }

        return redirect()
            ->route($this->indexRouteName())
            ->with('success', 'Album dokumentasi berhasil dihapus.');
    }
}
