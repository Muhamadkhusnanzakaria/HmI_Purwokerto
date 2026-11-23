<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with(['items.mediaAsset'])
            ->withCount('items')
            ->latest('published_at')
            ->get();

        return view('galeri', compact('galleries'));
    }
}
