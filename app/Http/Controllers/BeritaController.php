<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    /**
     * Menampilkan daftar berita yang sudah diterbitkan.
     */
    public function index(Request $request)
    {
        $articles = Article::query()
            ->with(['category', 'author', 'featuredImage'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->input('q');

                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery
                        ->where('title', 'like', '%' . $keyword . '%')
                        ->orWhere('excerpt', 'like', '%' . $keyword . '%');
                });
            })
            ->when($request->filled('kategori'), function ($query) use ($request) {
                $categorySlug = $request->input('kategori');

                if ($categorySlug !== 'all') {
                    $query->whereHas('category', function ($categoryQuery) use ($categorySlug) {
                        $categoryQuery->where('slug', $categorySlug);
                    });
                }
            })
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::query()
            ->orderBy('name')
            ->get();

        return view('berita', compact('articles', 'categories'));
    }

    /**
     * Menampilkan detail satu berita.
     */
    public function show(string $slug)
    {
        $article = Article::query()
            ->with(['category', 'author', 'featuredImage'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        $relatedArticles = Article::query()
            ->with(['category', 'featuredImage'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('id', '!=', $article->id)
            ->when($article->category_id, function ($query) use ($article) {
                $query->where('category_id', $article->category_id);
            })
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('berita-detail', compact(
            'article',
            'relatedArticles'
        ));
    }
}
