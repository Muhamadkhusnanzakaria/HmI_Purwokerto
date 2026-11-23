<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeadershipPeriod;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeadershipPeriodAdminController extends Controller
{
    public function index()
    {
        $periods = LeadershipPeriod::query()
            ->with('organization')
            ->withCount('members')
            ->orderByDesc('start_date')
            ->paginate(10);

        return view('admin.kepengurusan.periode.index', compact('periods'));
    }

    public function create()
    {
        $organizations = Organization::query()
            ->orderBy('name')
            ->get();

        return view(
            'admin.kepengurusan.periode.create',
            compact('organizations')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => [
                'required',
                'integer',
                'exists:organizations,id',
            ],
            'name' => ['required', 'string', 'max:120'],
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'status' => [
                'required',
                Rule::in(['draft', 'active', 'archived']),
            ],
        ]);

        if ($validated['status'] === 'active') {
            LeadershipPeriod::where(
                'organization_id',
                $validated['organization_id']
            )->where('status', 'active')->update([
                'status' => 'archived',
            ]);
        }

        LeadershipPeriod::create($validated);

        return redirect()
            ->route('admin.kepengurusan.periode.index')
            ->with('success', 'Periode kepengurusan berhasil ditambahkan.');
    }

    public function edit(LeadershipPeriod $periode)
    {
        $organizations = Organization::query()
            ->orderBy('name')
            ->get();

        return view(
            'admin.kepengurusan.periode.edit',
            compact('periode', 'organizations')
        );
    }

    public function update(Request $request, LeadershipPeriod $periode)
    {
        $validated = $request->validate([
            'organization_id' => [
                'required',
                'integer',
                'exists:organizations,id',
            ],
            'name' => ['required', 'string', 'max:120'],
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'status' => [
                'required',
                Rule::in(['draft', 'active', 'archived']),
            ],
        ]);

        if ($validated['status'] === 'active') {
            LeadershipPeriod::where(
                'organization_id',
                $validated['organization_id']
            )
                ->where('status', 'active')
                ->where('id', '!=', $periode->id)
                ->update(['status' => 'archived']);
        }

        $periode->update($validated);

        return redirect()
            ->route('admin.kepengurusan.periode.index')
            ->with('success', 'Periode kepengurusan berhasil diperbarui.');
    }

    public function destroy(LeadershipPeriod $periode)
    {
        if ($periode->members()->exists()) {
            return redirect()
                ->route('admin.kepengurusan.periode.index')
                ->with(
                    'error',
                    'Periode tidak dapat dihapus karena masih memiliki data pengurus.'
                );
        }

        $periode->delete();

        return redirect()
            ->route('admin.kepengurusan.periode.index')
            ->with('success', 'Periode kepengurusan berhasil dihapus.');
    }
}
