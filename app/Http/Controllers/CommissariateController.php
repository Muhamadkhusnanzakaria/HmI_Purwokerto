<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommissariateController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('commissariates')
            ->join(
                'organizations',
                'organizations.id',
                '=',
                'commissariates.organization_id'
            )
            ->select(
                'commissariates.*',
                'organizations.name as organization_name',
                'organizations.slug as organization_slug'
            )
            ->where('organizations.type', 'komisariat')
            ->where('organizations.status', 'active');

        // Pencarian dari parameter URL
        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where(
                    'organizations.name',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'commissariates.university',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'commissariates.address',
                    'like',
                    "%{$search}%"
                );
            });
        }

        // Ambil seluruh komisariat aktif untuk filter JavaScript
        $commissariates = $query
            ->orderBy('organizations.name')
            ->get();

        return view('komisariat', compact('commissariates'));
    }
}
