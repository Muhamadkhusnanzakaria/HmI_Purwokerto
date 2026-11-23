<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlumniProfile;
use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AlumniProfileAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = AlumniProfile::with(['photo', 'organization'])
            ->orderByDesc('updated_at');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where('full_name', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $alumni = $query->paginate(10)->withQueryString();

        return view('admin.kahmi.alumni.index', compact('alumni'));
    }

    public function create()
    {
        return view('admin.kahmi.alumni.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:180'],
            'graduation_year' => [
                'nullable',
                'integer',
                'min:1950',
                'max:' . (date('Y') + 1),
            ],
            'profession' => ['nullable', 'string', 'max:180'],
            'current_organization' => ['nullable', 'string', 'max:180'],
            'biography' => ['nullable', 'string'],
            'visibility' => [
                'required',
                Rule::in(['private', 'members_only', 'public']),
            ],
            'consent_to_publish' => ['nullable', 'accepted'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:20480',
            ],
        ]);

        $consent = $request->boolean('consent_to_publish');
        $storedPath = null;

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $consent,
                &$storedPath
            ) {
                $photoMediaId = null;

                if ($request->hasFile('photo')) {
                    $file = $request->file('photo');

                    $storedPath = $file->store('alumni', 'public');

                    if (!$storedPath) {
                        throw new \RuntimeException(
                            'Foto alumni gagal disimpan.'
                        );
                    }

                    $media = MediaAsset::create([
                        'organization_id' => null,
                        'uploaded_by' => $request->user()->id,
                        'disk' => 'public',
                        'path' => $storedPath,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'size_bytes' => $file->getSize(),
                        'alt_text' => 'Foto alumni ' .
                            $validated['full_name'],
                    ]);

                    $photoMediaId = $media->id;
                }

                AlumniProfile::create([
                    'organization_id' => null,
                    'full_name' => $validated['full_name'],
                    'graduation_year' =>
                    $validated['graduation_year'] ?? null,
                    'profession' => $validated['profession'] ?? null,
                    'current_organization' =>
                    $validated['current_organization'] ?? null,
                    'biography' => $validated['biography'] ?? null,
                    'photo_media_id' => $photoMediaId,
                    'visibility' => $validated['visibility'],
                    'consent_to_publish_at' =>
                    $consent ? now() : null,
                    'status' => 'draft',
                ]);
            });
        } catch (\Throwable $e) {
            if ($storedPath) {
                Storage::disk('public')->delete($storedPath);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.kahmi.alumni.index')
            ->with('success', 'Profil alumni berhasil ditambahkan.');
    }

    public function edit(AlumniProfile $alumni)
    {
        $alumni->load('photo');

        return view('admin.kahmi.alumni.edit', [
            'profile' => $alumni,
        ]);
    }

    public function update(Request $request, AlumniProfile $alumni)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:180'],
            'graduation_year' => [
                'nullable',
                'integer',
                'min:1950',
                'max:' . (date('Y') + 1),
            ],
            'profession' => ['nullable', 'string', 'max:180'],
            'current_organization' => ['nullable', 'string', 'max:180'],
            'biography' => ['nullable', 'string'],
            'visibility' => [
                'required',
                Rule::in(['private', 'members_only', 'public']),
            ],
            'consent_to_publish' => ['nullable', 'accepted'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:20480',
            ],
        ]);

        $newPath = null;
        $oldPhoto = null;

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $alumni,
                &$newPath,
                &$oldPhoto
            ) {
                $photoMediaId = $alumni->photo_media_id;

                if ($request->hasFile('photo')) {
                    $file = $request->file('photo');
                    $newPath = $file->store('alumni', 'public');

                    if (!$newPath) {
                        throw new \RuntimeException(
                            'Foto alumni gagal disimpan.'
                        );
                    }

                    $media = MediaAsset::create([
                        'organization_id' => null,
                        'uploaded_by' => $request->user()->id,
                        'disk' => 'public',
                        'path' => $newPath,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'size_bytes' => $file->getSize(),
                        'alt_text' => 'Foto alumni ' . $validated['full_name'],
                    ]);

                    $oldPhoto = $alumni->photo;
                    $photoMediaId = $media->id;
                }

                $consent = $request->boolean('consent_to_publish');

                $alumni->update([
                    'full_name' => $validated['full_name'],
                    'graduation_year' =>
                    $validated['graduation_year'] ?? null,
                    'profession' => $validated['profession'] ?? null,
                    'current_organization' =>
                    $validated['current_organization'] ?? null,
                    'biography' => $validated['biography'] ?? null,
                    'photo_media_id' => $photoMediaId,
                    'visibility' => $validated['visibility'],
                    'consent_to_publish_at' =>
                    $consent
                        ? ($alumni->consent_to_publish_at ?? now())
                        : null,
                ]);
            });
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }

            throw $e;
        }

        // Bersihkan foto lama hanya jika tidak digunakan profil lain.
        if ($oldPhoto && !$alumni->newQuery()
            ->where('photo_media_id', $oldPhoto->id)
            ->exists()) {
            // Foto yang baru dibuat tidak boleh terhapus.
            Storage::disk($oldPhoto->disk ?: 'public')
                ->delete($oldPhoto->path);

            $oldPhoto->delete();
        }

        return redirect()
            ->route('admin.kahmi.alumni.index')
            ->with('success', 'Profil alumni berhasil diperbarui.');
    }

    public function destroy(AlumniProfile $alumni)
    {
        $photo = $alumni->photo;

        DB::transaction(function () use ($alumni) {
            $alumni->delete();
        });

        if ($photo && !$alumni->newQuery()
            ->where('photo_media_id', $photo->id)
            ->exists()) {
            Storage::disk($photo->disk ?: 'public')
                ->delete($photo->path);

            $photo->delete();
        }

        return redirect()
            ->route('admin.kahmi.alumni.index')
            ->with('success', 'Profil alumni berhasil dihapus.');
    }

    public function activate(AlumniProfile $alumni)
    {
        if (
            $alumni->visibility === 'public' &&
            !$alumni->consent_to_publish_at
        ) {
            return redirect()
                ->route('admin.kahmi.alumni.index')
                ->with(
                    'error',
                    'Profil publik harus memiliki persetujuan publikasi terlebih dahulu.'
                );
        }

        $alumni->update([
            'status' => 'active',
        ]);

        return redirect()
            ->route('admin.kahmi.alumni.index')
            ->with('success', 'Profil alumni berhasil diaktifkan.');
    }
}
