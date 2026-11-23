<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeadershipDepartment;
use App\Models\LeadershipPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LeadershipDepartmentAdminController extends Controller
{
    public function index()
    {
        $departments = LeadershipDepartment::with('period')
            ->withCount('members')
            ->orderBy('leadership_period_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.kepengurusan.departemen.index', compact('departments'));
    }

    public function create()
    {
        $periods = LeadershipPeriod::orderByDesc('start_date')->get();

        return view('admin.kepengurusan.departemen.create', compact('periods'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'leadership_period_id' => [
                'required',
                'integer',
                'exists:leadership_periods,id',
            ],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['slug'] = $this->generateUniqueSlug(
            $validated['name'],
            $validated['leadership_period_id']
        );

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        LeadershipDepartment::create($validated);

        return redirect()
            ->route('admin.kepengurusan.departemen.index')
            ->with('success', 'Departemen berhasil ditambahkan.');
    }

    public function edit(LeadershipDepartment $departemen)
    {
        $periods = LeadershipPeriod::orderByDesc('start_date')->get();

        return view(
            'admin.kepengurusan.departemen.edit',
            compact('departemen', 'periods')
        );
    }

    public function update(Request $request, LeadershipDepartment $departemen)
    {
        $validated = $request->validate([
            'leadership_period_id' => [
                'required',
                'integer',
                'exists:leadership_periods,id',
            ],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = Str::slug($validated['name']);

        $slugExists = LeadershipDepartment::where(
            'leadership_period_id',
            $validated['leadership_period_id']
        )
            ->where('slug', $slug)
            ->where('id', '!=', $departemen->id)
            ->exists();

        if ($slugExists) {
            $slug .= '-' . $departemen->id;
        }

        $validated['slug'] = $slug;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $departemen->update($validated);

        return redirect()
            ->route('admin.kepengurusan.departemen.index')
            ->with('success', 'Departemen berhasil diperbarui.');
    }

    public function destroy(LeadershipDepartment $departemen)
    {
        $departemen->delete();

        return redirect()
            ->route('admin.kepengurusan.departemen.index')
            ->with('success', 'Departemen berhasil dihapus.');
    }

    private function generateUniqueSlug(string $name, int $periodId): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (
            LeadershipDepartment::where('leadership_period_id', $periodId)
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}

