<?php

namespace App\Http\Controllers;

use App\Models\ResearchReference;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResearchReferenceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = $request->string('q')->toString();

        $references = ResearchReference::query()
            ->when($user->isStudent(), fn ($q) => $q->where('user_id', $user->id))
            ->when($search, fn ($q) => $q->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('authors', 'like', "%{$search}%")
                    ->orWhere('journal', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('research.references.index', compact('references', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'authors' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'between:1900,2100'],
            'journal' => ['nullable', 'string', 'max:255'],
            'doi' => ['nullable', 'string', 'max:255'],
            'url' => ['nullable', 'url', 'max:2048'],
            'source' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ]);

        ResearchReference::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'accessed_at' => now()->toDateString(),
        ]);

        return back()->with('status', 'Referensi tersimpan beserta tanggal akses.');
    }
}
