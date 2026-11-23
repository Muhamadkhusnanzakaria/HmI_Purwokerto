<?php

namespace App\Http\Controllers;

use App\Models\LeadershipPeriod;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use App\Models\Event;
use App\Models\Article;
use App\Models\Gallery;

class OrganizationStructureController extends Controller
{
    public function index(): View
    {
        // Ambil periode kepengurusan yang aktif.
        $period = LeadershipPeriod::with([
            'organization',
            'members.department',
            'members.photo',
        ])
            ->where('status', 'active')
            ->orderByDesc('start_date')
            ->first();

        $chairperson = null;
        $secretary = null;
        $treasurer = null;
        $departments = collect();

        if ($period) {
            $members = $period->members
                ->sortBy([
                    ['sort_order', 'asc'],
                    ['name', 'asc'],
                ])
                ->values();

            // Pisahkan pengurus inti berdasarkan jabatan.
            $chairperson = $members->first(
                fn($member) => mb_strtolower(trim($member->position)) === 'ketua umum'
            );

            $secretary = $members->first(
                fn($member) => mb_strtolower(trim($member->position)) === 'sekretaris umum'
            );

            $treasurer = $members->first(
                fn($member) => mb_strtolower(trim($member->position)) === 'bendahara umum'
            );

            // Kelompokkan anggota berdasarkan departemen.
            $departments = $period->members
                ->filter(fn($member) => $member->department !== null)
                ->groupBy('leadership_department_id')
                ->map(function ($members) {
                    $department = $members->first()->department;

                    $department->setRelation(
                        'members',
                        $members->sortBy([
                            ['sort_order', 'asc'],
                            ['name', 'asc'],
                        ])->values()
                    );

                    return $department;
                })
                ->sortBy([
                    ['sort_order', 'asc'],
                    ['name', 'asc'],
                ])
                ->values();
        }

        return view('struktur-organisasi', compact(
            'period',
            'chairperson',
            'secretary',
            'treasurer',
            'departments'
        ));
    }

    public function home(): View
    {
        $period = LeadershipPeriod::with([
            'organization',
            'members.department',
            'members.photo',
        ])
            ->where('status', 'active')
            ->orderByDesc('start_date')
            ->first();

        $chairperson = null;
        $secretary = null;
        $treasurer = null;
        $departments = collect();

        if ($period) {
            $members = $period->members
                ->sortBy([
                    ['sort_order', 'asc'],
                    ['name', 'asc'],
                ])
                ->values();

            $chairperson = $members->first(
                fn($member) => mb_strtolower(trim($member->position)) === 'ketua umum'
            );

            $secretary = $members->first(
                fn($member) => mb_strtolower(trim($member->position)) === 'sekretaris umum'
            );

            $treasurer = $members->first(
                fn($member) => mb_strtolower(trim($member->position)) === 'bendahara umum'
            );

            $departments = $period->members
                ->filter(fn($member) => $member->department !== null)
                ->groupBy('leadership_department_id')
                ->map(function ($members) {
                    $department = $members->first()->department;

                    $department->setRelation(
                        'members',
                        $members->sortBy([
                            ['sort_order', 'asc'],
                            ['name', 'asc'],
                        ])->values()
                    );

                    return $department;
                })
                ->sortBy([
                    ['sort_order', 'asc'],
                    ['name', 'asc'],
                ])
                ->values();
        }

        $commissariates = DB::table('commissariates')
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
            ->where('organizations.status', 'active')
            ->orderBy('organizations.name')
            ->get();

        $upcomingEvents = Event::query()
            ->with(['organization', 'featuredImage'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->get();

        $featuredEvent = $upcomingEvents->first();

        $otherEvents = $upcomingEvents
            ->skip(1)
            ->take(3)
            ->values();

        $latestArticles = Article::query()
            ->with(['category', 'author', 'featuredImage'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        $featuredArticle = $latestArticles->first();

        $otherArticles = $latestArticles
            ->skip(1)
            ->take(3)
            ->values();

        $homeGalleries = Gallery::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->whereHas('items.mediaAsset')
            ->with(['items.mediaAsset'])
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('home', compact(
            'period',
            'chairperson',
            'secretary',
            'treasurer',
            'departments',
            'commissariates',
            'upcomingEvents',
            'featuredEvent',
            'otherEvents',
            'latestArticles',
            'featuredArticle',
            'otherArticles',
            'homeGalleries'
        ));
    }
}
