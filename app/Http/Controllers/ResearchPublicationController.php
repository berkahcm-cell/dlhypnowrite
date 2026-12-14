<?php

namespace App\Http\Controllers;

use App\Models\ResearchPublication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResearchPublicationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $publications = ResearchPublication::query()
            ->with('user')
            ->when($user->isStudent(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->paginate(10);

        return view('research.publications.index', compact('publications'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:journal,proceeding,book,book_chapter,report,manuscript'],
            'authors' => ['nullable', 'string', 'max:500'],
            'abstract' => ['nullable', 'string', 'max:5000'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'doi' => ['nullable', 'string', 'max:255'],
            'journal' => ['nullable', 'string', 'max:255'],
        ]);

        ResearchPublication::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'status' => 'draft',
        ]);

        return back()->with('status', 'Dokumen publikasi berhasil ditambahkan sebagai draft.');
    }
}
