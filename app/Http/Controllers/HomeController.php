<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Event;
use App\Models\Portfolio;
use App\Models\ResearchPublication;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('public.home', [
            'courses' => Course::published()
                ->with('lecturer')
                ->withCount('classes')
                ->latest()
                ->take(3)
                ->get(),
            'portfolios' => Portfolio::public()
                ->with(['user', 'category'])
                ->latest('published_at')
                ->take(3)
                ->get(),
            'publications' => ResearchPublication::with('user')
                ->whereIn('status', ['published', 'accepted'])
                ->latest()
                ->take(3)
                ->get(),
            'upcomingEvents' => Event::query()
                ->published()
                ->upcoming()
                ->withCount(['activeRegistrations as active_registrations_count'])
                ->orderBy('starts_at')
                ->take(3)
                ->get(),
        ]);
    }

    public function about(): View
    {
        return view('public.about', [
            'lecturer' => User::where('role', 'lecturer')->first(),
        ]);
    }

    public function program(): View
    {
        return view('public.program', [
            'courses' => Course::published()->with('lecturer')->withCount('classes')->get(),
        ]);
    }

    public function gallery(): View
    {
        return view('public.gallery', [
            'portfolios' => Portfolio::public()
                ->with(['user', 'category'])
                ->latest('published_at')
                ->paginate(9),
        ]);
    }

    public function pwaGuide(): View
    {
        return view('public.pwa-guide');
    }

    public function contact(): View
    {
        return view('public.contact');
    }
}
