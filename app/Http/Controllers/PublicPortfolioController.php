<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\View\View;

class PublicPortfolioController extends Controller
{
    public function show(Portfolio $portfolio): View
    {
        abort_unless($portfolio->status === 'public', 404);

        return view('public.portfolio-show', [
            'portfolio' => $portfolio->load(['user', 'category']),
        ]);
    }
}
