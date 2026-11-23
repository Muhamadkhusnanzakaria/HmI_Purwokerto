<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeadershipDepartment;
use App\Models\LeadershipMember;
use App\Models\LeadershipPeriod;
use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LeadershipMemberAdminController extends Controller
{
    /**
     * Menampilkan daftar pengurus.
     */
    public function index(Request $request)
    {
        $periods = LeadershipPeriod::query()
            ->with('organization')
            ->orderByDesc('start_date')
            ->get();

        $departments = LeadershipDepartment::query()
            ->with('period')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $query = LeadershipMember::query()
            ->with([
                'period.organization',
                'department',
                'photo',
            ]);

        if ($request->filled('periode')) {
            $query->where(
                'leadership_period_id',
                $request->periode
            );
        }

        if ($request->filled('departemen')) {
            $query->where(
                'leadership_department_id',
                $request->departemen
            );
        }

        $members = $query
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.kepengurusan.pengurus.index',
            compact('members', 'periods', 'departments')
        );
    }

    /**
     * Menampilkan formulir tambah pengurus.
     */
    public function create()
    {
        $periods = LeadershipPeriod::query()
            ->with('organization')
            ->orderByDesc('start_date')
            ->get();

        $departments = LeadershipDepartment::query()
            ->with('period')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view(
            'admin.kepengurusan.pengurus.create',
            compact('periods', 'departments')
        );
    }

    /**
     * Menyimpan pengurus baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'leadership_period_id' => [
                'required',
                'integer',
                'exists:leadership_periods,id',
            ],
            'leadership_department_id' => [
                'nullable',
                'integer',
                'exists:leadership_departments,id',
            ],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'position' => [
                'required',
                'string',
                'max:150',
            ],
            'student_id' => [
                'nullable',
                'string',
                'max:50',
            ],
            'biography' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
                'max:9999',
            ],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $this->validateDepartmentPeriod(
            $validated['leadership_department_id'] ?? null,
            $validated['leadership_period_id']
        );

        $member = DB::transaction(function () use (
            $request,
            $validated
        ) {
            $photo = null;

            if ($request->hasFile('photo')) {
                $file = $request->file('photo');

                $path = $file->store('kepengurusan', 'public');

                try {
                    $period = LeadershipPeriod::findOrFail(
                        $validated['leadership_period_id']
                    );

                    $photo = MediaAsset::create([
                        'organization_id' => $period->organization_id,
                        'uploaded_by' => auth()->id(),
                        'disk' => 'public',
                        'path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'size_bytes' => $file->getSize(),
                        'alt_text' => 'Foto ' . $validated['name'],
                    ]);
                } catch (\Throwable $e) {
                    Storage::disk('public')->delete($path);
                    throw $e;
                }
            }

            return LeadershipMember::create([
                'leadership_period_id' =>
                    $validated['leadership_period_id'],

                'leadership_department_id' =>
                    $validated['leadership_department_id'] ?? null,

                'name' => $validated['name'],
                'position' => $validated['position'],
                'student_id' => $validated['student_id'] ?? null,
                'biography' => $validated['biography'] ?? null,
                'photo_media_id' => $photo?->id,
                'sort_order' => $validated['sort_order'] ?? 0,
            ]);
        });

        return redirect()
            ->route('admin.kepengurusan.pengurus.index')
            ->with('success', 'Data pengurus berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit pengurus.
     */
    public function edit(LeadershipMember $pengurus)
    {
        $periods = LeadershipPeriod::query()
            ->with('organization')
            ->orderByDesc('start_date')
            ->get();

        $departments = LeadershipDepartment::query()
            ->with('period')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $pengurus->load([
            'period.organization',
            'department',
            'photo',
        ]);

        return view(
            'admin.kepengurusan.pengurus.edit',
            compact('pengurus', 'periods', 'departments')
        );
    }

    /**
     * Memperbarui data pengurus.
     */
    public function update(
        Request $request,
        LeadershipMember $pengurus
    ) {
        $validated = $request->validate([
            'leadership_period_id' => [
                'required',
                'integer',
                'exists:leadership_periods,id',
            ],
            'leadership_department_id' => [
                'nullable',
                'integer',
                'exists:leadership_departments,id',
            ],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'position' => [
                'required',
                'string',
                'max:150',
            ],
            'student_id' => [
                'nullable',
                'string',
                'max:50',
            ],
            'biography' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
                'max:9999',
            ],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $this->validateDepartmentPeriod(
            $validated['leadership_department_id'] ?? null,
            $validated['leadership_period_id']
        );

        $oldPhoto = null;
        $newPhotoPath = null;

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $pengurus,
                &$oldPhoto,
                &$newPhotoPath
            ) {
                $photoId = $pengurus->photo_media_id;

                if ($request->hasFile('photo')) {
                    $file = $request->file('photo');

                    $newPhotoPath = $file->store(
                        'kepengurusan',
                        'public'
                    );

                    try {
                        $period = LeadershipPeriod::findOrFail(
                            $validated['leadership_period_id']
                        );

                        $photo = MediaAsset::create([
                            'organization_id' => $period->organization_id,
                            'uploaded_by' => auth()->id(),
                            'disk' => 'public',
                            'path' => $newPhotoPath,
                            'original_name' =>
                                $file->getClientOriginalName(),
                            'mime_type' => $file->getMimeType(),
                            'size_bytes' => $file->getSize(),
                            'alt_text' => 'Foto ' . $validated['name'],
                        ]);

                        $oldPhoto = $pengurus->photo;
                        $photoId = $photo->id;
                    } catch (\Throwable $e) {
                        Storage::disk('public')->delete($newPhotoPath);
                        $newPhotoPath = null;
                        throw $e;
                    }
                }

                $pengurus->update([
                    'leadership_period_id' =>
                        $validated['leadership_period_id'],

                    'leadership_department_id' =>
                        $validated['leadership_department_id'] ?? null,

                    'name' => $validated['name'],
                    'position' => $validated['position'],
                    'student_id' => $validated['student_id'] ?? null,
                    'biography' => $validated['biography'] ?? null,
                    'photo_media_id' => $photoId,
                    'sort_order' => $validated['sort_order'] ?? 0,
                ]);
            });
        } catch (\Throwable $e) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $e;
        }

        if ($oldPhoto) {
            $this->deletePhotoIfUnused($oldPhoto);
        }

        return redirect()
            ->route('admin.kepengurusan.pengurus.index')
            ->with('success', 'Data pengurus berhasil diperbarui.');
    }

    /**
     * Menghapus pengurus.
     */
    public function destroy(LeadershipMember $pengurus)
    {
        $photo = $pengurus->photo;

        $pengurus->delete();

        if ($photo) {
            $this->deletePhotoIfUnused($photo);
        }

        return redirect()
            ->route('admin.kepengurusan.pengurus.index')
            ->with('success', 'Data pengurus berhasil dihapus.');
    }

    /**
     * Memastikan departemen berada pada periode yang dipilih.
     */
    private function validateDepartmentPeriod(
        ?int $departmentId,
        int $periodId
    ): void {
        if ($departmentId === null) {
            return;
        }

        $isValid = LeadershipDepartment::query()
            ->whereKey($departmentId)
            ->where('leadership_period_id', $periodId)
            ->exists();

        if (!$isValid) {
            throw ValidationException::withMessages([
                'leadership_department_id' =>
                    'Departemen harus berasal dari periode kepengurusan yang dipilih.',
            ]);
        }
    }

    /**
     * Menghapus file dan data media jika tidak lagi digunakan.
     */
    private function deletePhotoIfUnused(MediaAsset $photo): void
    {
        $stillUsed = LeadershipMember::query()
            ->where('photo_media_id', $photo->id)
            ->exists();

        if (!$stillUsed) {
            $disk = $photo->disk;
            $path = $photo->path;

            $photo->delete();

            Storage::disk($disk)->delete($path);
        }
    }
}
