<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventAdminController extends Controller
{

    public function index(Request $request)
    {
        $query = Event::query()
            ->with(['organization', 'creator', 'featuredImage']);

        if (! $this->isSuperAdmin()) {
            $query->where(
                'organization_id',
                $this->currentCommissariateOrganizationId()
            );
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $events = $query
            ->orderByDesc('starts_at')
            ->paginate(10)
            ->withQueryString();

        $totalEvents = (clone $query)->count();

        return view('admin.agenda.index', compact(
            'events',
            'totalEvents'
        ));
    }

    public function create()
    {
        $organizations = $this->availableOrganizations();

        return view('admin.agenda.create', compact('organizations'));
    }

    public function store(Request $request)
    {
        $organizationId = $this->resolveOrganizationId($request);

        $validated = $this->validateEvent($request);

        $event = new Event();
        $event->organization_id = $organizationId;
        $event->created_by = $request->user()->id;
        $event->title = $validated['title'];
        $event->slug = $this->uniqueSlug($validated['title']);
        $event->description = $validated['description'] ?? null;
        $event->location = $validated['location'] ?? null;
        $event->starts_at = $validated['starts_at'];
        $event->ends_at = $validated['ends_at'] ?? null;
        $event->registration_url = $validated['registration_url'] ?? null;
        $event->status = $validated['status'];
        $event->published_at = $validated['status'] === 'published'
            ? now()
            : null;

        DB::transaction(function () use ($event, $request, $organizationId) {
            $event->save();

            $image = $this->storeFeaturedImage(
                $request,
                $organizationId
            );

            if ($image) {
                $event->featured_image_id = $image->id;
                $event->save();
            }
        });

        return redirect()
            ->route($this->indexRouteName())
            ->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        $this->authorizeEvent($event);

        $organizations = $this->availableOrganizations();

        return view('admin.agenda.edit', compact(
            'event',
            'organizations'
        ));
    }

    public function update(Request $request, Event $event)
    {
        $this->authorizeEvent($event);

        $organizationId = $this->resolveOrganizationId($request);
        $validated = $this->validateEvent($request);

        $oldImage = $event->featuredImage;
        $newImage = null;

        DB::transaction(function () use (
            $request,
            $validated,
            $event,
            $organizationId,
            &$newImage
        ) {
            $event->organization_id = $organizationId;
            $event->title = $validated['title'];

            $event->slug = $this->uniqueSlug(
                $validated['title'],
                $event->id
            );

            $event->description = $validated['description'] ?? null;
            $event->location = $validated['location'] ?? null;
            $event->starts_at = $validated['starts_at'];
            $event->ends_at = $validated['ends_at'] ?? null;
            $event->registration_url = $validated['registration_url'] ?? null;

            $newStatus = $validated['status'];
            $event->status = $newStatus;

            if ($newStatus === 'published') {
                $event->published_at ??= now();
            } else {
                $event->published_at = null;
            }

            $event->save();

            $newImage = $this->storeFeaturedImage(
                $request,
                $organizationId
            );

            if ($newImage) {
                $event->featured_image_id = $newImage->id;
                $event->save();
            }
        });

        if (
            $newImage &&
            $oldImage &&
            $oldImage->id !== $newImage->id
        ) {
            $stillUsed = Event::where(
                'featured_image_id',
                $oldImage->id
            )->exists();

            if (! $stillUsed) {
                Storage::disk($oldImage->disk ?: 'public')
                    ->delete($oldImage->path);

                $oldImage->delete();
            }
        }

        return redirect()
            ->route($this->indexRouteName())
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Event $event)
    {
        $this->authorizeEvent($event);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $event->status = $validated['status'];
        $event->published_at = $event->status === 'published'
            ? ($event->published_at ?? now())
            : null;

        $event->save();

        return redirect()
            ->route($this->indexRouteName())
            ->with('success', $event->status === 'published'
                ? 'Agenda berhasil dipublikasikan.'
                : 'Agenda dikembalikan menjadi draft.');
    }

    public function destroy(Event $event)
    {
        $this->authorizeEvent($event);

        // Tidak menghapus file media karena mungkin dipakai konten lain.
        $event->delete();

        return redirect()
            ->route($this->indexRouteName())
            ->with('success', 'Agenda berhasil dihapus.');
    }

    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],
            'registration_url' => ['nullable', 'url', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'featured_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
            'organization_id' => [
                Rule::requiredIf(fn () => $this->isSuperAdmin()),
                'nullable',
                'integer',
                Rule::exists('organizations', 'id')
                    ->where('status', 'active'),
            ],
        ]);
    }

    private function availableOrganizations()
    {
        if (! $this->isSuperAdmin()) {
            return DB::table('organizations')
                ->where(
                    'id',
                    $this->currentCommissariateOrganizationId()
                )
                ->get();
        }

        return DB::table('organizations')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
    }

    private function resolveOrganizationId(Request $request): int
    {
        if ($this->isSuperAdmin()) {
            return (int) $request->input('organization_id');
        }

        return $this->currentCommissariateOrganizationId();
    }

    private function authorizeEvent(Event $event): void
    {
        if ($this->isSuperAdmin()) {
            return;
        }

        abort_unless(
            $event->organization_id ===
                $this->currentCommissariateOrganizationId(),
            403,
            'Anda tidak memiliki akses ke agenda organisasi ini.'
        );
    }

    private function isSuperAdmin(): bool
    {
        $user = auth()->user();

        abort_unless($user, 401);

        $allowed = $user->roles()
            ->where('roles.code', 'super_admin')
            ->wherePivot('status', 'active')
            ->wherePivotNull('revoked_at')
            ->exists();

        if ($allowed) {
            return true;
        }

        // Pengguna selain Super Admin harus Admin Komisariat aktif.
        $this->currentCommissariateOrganizationId();

        return false;
    }

    private function currentCommissariateOrganizationId(): int
    {
        $user = auth()->user();

        abort_unless($user, 401);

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
            ->whereNull('caa.revoked_at')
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

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'agenda';
        $slug = $base;
        $counter = 1;

        while (
            Event::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private function storeFeaturedImage(
        Request $request,
        int $organizationId
    ): ?MediaAsset {
        if (! $request->hasFile('featured_image')) {
            return null;
        }

        $file = $request->file('featured_image');
        $path = $file->store('agenda', 'public');

        if (! $path) {
            throw new \RuntimeException('Gagal menyimpan gambar agenda.');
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

    private function indexRouteName(): string
    {
        return $this->isSuperAdmin()
            ? 'admin.agenda.index'
            : 'admin.commissariate.agenda.index';
    }
}
