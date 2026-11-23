<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $publishedEvents = Event::query()
            ->with(['organization', 'featuredImage'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());

        $upcomingEvents = (clone $publishedEvents)
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->get();

        $archivedEvents = (clone $publishedEvents)
            ->where('starts_at', '<', now())
            ->orderByDesc('starts_at')
            ->get();

        $calendarEvents = (clone $publishedEvents)
            ->orderBy('starts_at')
            ->get();

        return view('agenda', compact(
            'upcomingEvents',
            'archivedEvents',
            'calendarEvents'
        ));
    }
}
