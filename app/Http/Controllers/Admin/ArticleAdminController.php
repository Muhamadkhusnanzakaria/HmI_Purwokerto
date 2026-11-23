<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Article;
use App\Models\Category;
use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArticleAdminController extends Controller
{
    /**
     * Menampilkan daftar berita.
     */

    public function index(Request $request)
    {
        $organizationId = $this->currentOrganizationId();

        $query = Article::query()
            ->where('organization_id', $organizationId)
            ->with(['category', 'author', 'featuredImage']);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        $articles = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::query()
            ->where(function ($query) use ($organizationId) {
                $query->where('organization_id', $organizationId)
                    ->orWhereNull('organization_id');
            })
            ->orderBy('name')
            ->get();

        $statuses = Article::query()
            ->where('organization_id', $organizationId)
            ->whereNotNull('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');

        $totalArticles = Article::query()
            ->where('organization_id', $organizationId)
            ->count();

        return view('admin.berita.index', compact(
            'articles',
            'categories',
            'statuses',
            'totalArticles'
        ));
    }
    /**
     * Menampilkan formulir tambah berita.
     */

    /**
     * Menampilkan formulir tambah berita.
     */
    public function create()
    {
        $organizationId = $this->currentOrganizationId();

        $categories = Category::query()
            ->where(function ($query) use ($organizationId) {
                $query->where('organization_id', $organizationId)
                    ->orWhereNull('organization_id');
            })
            ->orderBy('name')
            ->get();

        return view('admin.berita.create', compact('categories'));
    }

    /**
     * Menyimpan berita baru ke organisasi yang sesuai.
     */
    public function store(Request $request)
    {
        $organizationId = $this->currentOrganizationId();
        $isCommissariate = $this->isCommissariateAdmin();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],

            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')
                    ->where(function ($query) use ($organizationId) {
                        $query->where(function ($subQuery) use ($organizationId) {
                            $subQuery->where('organization_id', $organizationId)
                                ->orWhereNull('organization_id');
                        });
                    }),
            ],

            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],

            'featured_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:20480',
            ],
        ], [
            'title.required' => 'Judul berita wajib diisi.',
            'title.max' => 'Judul berita maksimal 255 karakter.',
            'category_id.exists' => 'Kategori tidak valid atau bukan milik organisasi Anda.',
            'excerpt.max' => 'Ringkasan berita maksimal 500 karakter.',
            'body.required' => 'Isi berita wajib diisi.',
            'featured_image.image' => 'File yang diunggah harus berupa gambar.',
            'featured_image.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WebP.',
            'featured_image.max' => 'Ukuran gambar maksimal 20 MB.',
        ]);

        $baseSlug = Str::slug($validated['title']);

        if ($baseSlug === '') {
            $baseSlug = 'berita';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (Article::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $article = new Article();
        $article->organization_id = $organizationId;
        $article->author_id = $request->user()->id;
        $article->title = $validated['title'];
        $article->slug = $slug;
        $article->category_id = $validated['category_id'] ?? null;
        $article->excerpt = $validated['excerpt'] ?? null;
        $article->body = $validated['body'];
        $article->status = $isCommissariate ? 'pending_review' : 'draft';
        $article->published_at = null;

        DB::transaction(function () use ($article, $request, $organizationId) {
            $article->save();

            $image = $this->storeFeaturedImage($request, $organizationId);

            if ($image) {
                $article->featured_image_id = $image->id;
                $article->save();
            }
        });

        return redirect()
            ->route($this->articleIndexRouteName())
            ->with(
                'success',
                $isCommissariate
                    ? 'Berita berhasil dikirim untuk ditinjau oleh HMI Cabang.'
                    : 'Berita berhasil disimpan sebagai draft.'
            );
    }

    /**
     * Menampilkan formulir edit berita.
     */

    public function edit(Article $article)
    {
        $this->authorizeArticleOrganization($article);

        $organizationId = $this->currentOrganizationId();

        $categories = Category::query()
            ->where(function ($query) use ($organizationId) {
                $query->where('organization_id', $organizationId)
                    ->orWhereNull('organization_id');
            })
            ->orderBy('name')
            ->get();

        return view('admin.berita.edit', compact('article', 'categories'));
    }

    /**
     * Memperbarui berita yang sudah tersimpan.
     */
    public function update(Request $request, Article $article)
    {
        $this->authorizeArticleOrganization($article);
        $organizationId = $this->currentOrganizationId();
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')
                    ->where(function ($query) use ($organizationId) {
                        $query->where(function ($subQuery) use ($organizationId) {
                            $subQuery->where('organization_id', $organizationId)
                                ->orWhereNull('organization_id');
                        });
                    }),
            ],
            'excerpt' => [
                'nullable',
                'string',
                'max:500',
            ],
            'body' => [
                'required',
                'string',
            ],
            'featured_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:20480',
            ],
        ], [
            'title.required' => 'Judul berita wajib diisi.',
            'title.max' => 'Judul berita maksimal 255 karakter.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'excerpt.max' => 'Ringkasan berita maksimal 500 karakter.',
            'body.required' => 'Isi berita wajib diisi.',
            'featured_image.image' => 'File yang diunggah harus berupa gambar.',
            'featured_image.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WebP.',
            'featured_image.max' => 'Ukuran gambar maksimal 10 MB.',
        ]);


        $oldImage = $article->featuredImage;

        $newImage = null;


        DB::transaction(function () use (
            $request,
            $validated,
            $article,
            $organizationId,
            &$newImage
        ) {


            $article->title = $validated['title'];
            $article->category_id = $validated['category_id'] ?? null;
            $article->excerpt = $validated['excerpt'] ?? null;
            $article->body = $validated['body'];

            $article->save();
        });

        // Hapus gambar lama hanya jika sudah tidak digunakan
        // oleh berita lain.
        if (
            $newImage &&
            $oldImage &&
            $oldImage->id !== $newImage->id
        ) {
            $stillUsed = Article::withTrashed()
                ->where('featured_image_id', $oldImage->id)
                ->exists();

            if (!$stillUsed) {
                $oldDisk = $oldImage->disk ?: 'public';

                Storage::disk($oldDisk)->delete($oldImage->path);

                $oldImage->delete();
            }
        }

        return redirect()
            ->route($this->articleIndexRouteName())
            ->with('success', 'Berita berhasil diperbarui.');
    }
    /**
     * Menghapus berita menggunakan soft delete.
     */

    public function destroy(Article $article)
    {
        $this->authorizeArticleOrganization($article);

        $article->delete();

        return redirect()
            ->route($this->articleIndexRouteName())
            ->with('success', 'Berita berhasil dihapus.');
    }
    /**
     * Menyimpan gambar utama berita dan metadata-nya.
     */
    private function storeFeaturedImage(
        Request $request,
        int $organizationId
    ): ?MediaAsset {
        if (!$request->hasFile('featured_image')) {
            return null;
        }

        $file = $request->file('featured_image');

        $path = $file->store('berita', 'public');

        if (!$path) {
            throw new \RuntimeException('Gagal menyimpan file gambar.');
        }

        try {
            return MediaAsset::create([
                'organization_id' => $organizationId,
                'uploaded_by' => $request->user()->id,
                'disk' => 'public',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size_bytes' => $file->getSize(),
                'alt_text' => null,
            ]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);

            throw $e;
        }
    }

    /**
     * Mengubah status publikasi berita.
     */
    public function updateStatus(Request $request, Article $article)
    {
        $this->authorizeArticleOrganization($article);

        $isCommissariate = $this->isCommissariateAdmin();

        // Admin Komisariat tidak boleh menerbitkan berita langsung.
        if ($isCommissariate) {
            abort_unless(
                in_array($request->input('status'), ['draft', 'pending_review'], true),
                403,
                'Admin Komisariat harus mengirim berita untuk ditinjau HMI Cabang.'
            );
        }

        $allowedStatuses = $isCommissariate
            ? ['draft', 'pending_review']
            : ['draft', 'published'];

        $validated = $request->validate([
            'status' => ['required', Rule::in($allowedStatuses)],
        ]);

        $previousStatus = $article->status;
        $newStatus = $validated['status'];

        DB::transaction(function () use (
            $article,
            $previousStatus,
            $newStatus
        ) {
            $article->status = $newStatus;

            if ($newStatus === 'published') {
                if (!$article->published_at || $article->published_at->isFuture()) {
                    $article->published_at = now();
                }
            } else {
                $article->published_at = null;
            }

            $article->save();

            DB::table('publication_workflows')->insert([
                'article_id' => $article->id,
                'actor_id' => auth()->id(),
                'action' => 'status_changed',
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'notes' => null,
                'created_at' => now(),
            ]);
        });

        $message = match ($newStatus) {
            'published' => 'Berita berhasil diterbitkan.',
            'pending_review' => 'Berita berhasil dikirim untuk ditinjau.',
            default => 'Berita berhasil dikembalikan menjadi draft.',
        };

        return redirect()
            ->route($this->articleIndexRouteName())
            ->with('success', $message);
    }
    /**
     * Memeriksa apakah pengguna merupakan Admin Komisariat aktif.
     */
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

    /**
     * Mengambil ID organisasi yang boleh dikelola pengguna.
     *
     * Admin Komisariat dibatasi pada organisasi penugasannya.
     * Admin HMI dan Super Admin menggunakan organisasi HMI Cabang.
     */
    private function currentOrganizationId(): int
    {
        $user = auth()->user();

        abort_unless($user, 401);

        if ($this->isCommissariateAdmin()) {
            $organizationId = DB::table('commissariate_admin_assignments as caa')
                ->join('commissariates as c', 'c.id', '=', 'caa.commissariate_id')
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
                'Anda tidak memiliki penugasan Admin Komisariat yang aktif.'
            );

            return (int) $organizationId;
        }

        $hasHmiAccess = $user->roles()
            ->whereIn('roles.code', ['super_admin', 'admin_hmi'])
            ->wherePivot('status', 'active')
            ->wherePivotNull('revoked_at')
            ->exists();

        abort_unless(
            $hasHmiAccess,
            403,
            'Anda tidak memiliki akses pengelolaan berita.'
        );

        return 1;
    }

    /**
     * Memastikan berita yang diakses milik organisasi admin.
     */
    private function authorizeArticleOrganization(Article $article): void
    {
        abort_unless(
            $article->organization_id === $this->currentOrganizationId(),
            403,
            'Anda tidak memiliki akses ke berita organisasi ini.'
        );
    }

    /**
     * Menentukan halaman daftar berita sesuai jenis admin.
     */
    private function articleIndexRouteName(): string
    {
        return $this->isCommissariateAdmin()
            ? 'admin.commissariate.berita.index'
            : 'admin.berita.index';
    }

    /**
     * Menampilkan berita yang menunggu persetujuan HMI Cabang.
     */

    /**
     * Menampilkan berita Komisariat yang menunggu persetujuan HMI Cabang.
     */
    public function pendingReview()
    {
        $articles = Article::query()
            ->where('articles.status', 'pending_review')
            ->whereHas('organization', function ($query) {
                $query->where('type', 'komisariat')
                    ->where('status', 'active');
            })
            ->with(['category', 'author', 'featuredImage', 'organization'])
            ->orderByDesc('articles.created_at')
            ->paginate(10);

        return view('admin.berita.pending-review', compact('articles'));
    }

    /**
     * Menyetujui dan menerbitkan berita Komisariat.
     */
    public function approve(Article $article)
    {
        abort_unless(
            $article->status === 'pending_review',
            422,
            'Berita ini tidak sedang menunggu persetujuan.'
        );

        method_exists(new \App\Models\Article(), 'organization');

        $previousStatus = $article->status;

        DB::transaction(function () use ($article, $previousStatus) {
            $article->status = 'published';
            $article->published_at = now();
            $article->save();

            DB::table('publication_workflows')->insert([
                'article_id' => $article->id,
                'actor_id' => auth()->id(),
                'action' => 'approved',
                'previous_status' => $previousStatus,
                'new_status' => 'published',
                'notes' => null,
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.berita.pending-review')
            ->with('success', 'Berita berhasil disetujui dan diterbitkan.');
    }
}
