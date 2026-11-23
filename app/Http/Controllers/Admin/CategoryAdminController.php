<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryAdminController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->withCount('articles')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.kategori.index', compact('categories'));
    }

    public function create()
    {
        $organizations = Organization::query()
            ->orderBy('name')
            ->get();

        return view('admin.kategori.create', compact('organizations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'organization_id' => [
                'nullable',
                'integer',
                'exists:organizations,id',
            ],
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;

        while (
            Category::where('slug', $slug)
                ->where('organization_id', $validated['organization_id'] ?? null)
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        Category::create([
            'organization_id' => $validated['organization_id'] ?? null,
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $kategori)
    {
        $organizations = Organization::query()
            ->orderBy('name')
            ->get();

        return view(
            'admin.kategori.edit',
            compact('kategori', 'organizations')
        );
    }

    public function update(Request $request, Category $kategori)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'organization_id' => [
                'nullable',
                'integer',
                'exists:organizations,id',
            ],
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;

        while (
            Category::where('slug', $slug)
                ->where('organization_id', $validated['organization_id'] ?? null)
                ->where('id', '!=', $kategori->id)
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $kategori->update([
            'organization_id' => $validated['organization_id'] ?? null,
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $kategori)
    {
        if ($kategori->articles()->exists()) {
            return redirect()
                ->route('admin.kategori.index')
                ->with(
                    'error',
                    'Kategori tidak dapat dihapus karena masih digunakan oleh berita.'
                );
        }

        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
