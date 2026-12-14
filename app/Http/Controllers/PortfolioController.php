<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('portfolio.index', [
            'portfolios' => Portfolio::where('user_id', $user->id)
                ->with('category')
                ->latest()
                ->paginate(9),
            'categories' => PortfolioCategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:3000'],
            'portfolio_category_id' => ['nullable', 'exists:portfolio_categories,id'],
            'status' => ['required', 'in:private,public'],
        ]);

        Portfolio::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'published_at' => $validated['status'] === 'public' ? now() : null,
        ]);

        return back()->with('status', 'Karya ditambahkan ke portofolio.');
    }
}
