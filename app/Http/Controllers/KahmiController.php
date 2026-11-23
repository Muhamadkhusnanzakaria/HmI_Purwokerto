<?php

namespace App\Http\Controllers;

use App\Models\AlumniProfile;
use Illuminate\Http\Request;

class KahmiController extends Controller
{
    public function index(Request $request)
    {
        $query = AlumniProfile::publiclyVisible()
            ->with('photo')
            ->orderBy('full_name');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where('full_name', 'like', "%{$search}%");
        }

        $alumni = $query->paginate(12)->withQueryString();

        return view('kahmi', compact('alumni'));
    }
}
