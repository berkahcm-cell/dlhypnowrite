<?php

namespace App\Http\Controllers;

use App\Models\ResearchInnovation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResearchInnovationController extends Controller
{
    private const STATUSES = [
        'idea' => 'Ide',
        'prototype' => 'Prototipe',
        'validated' => 'Tervalidasi',
        'hki' => 'HKI',
    ];

    public function index(Request $request): View
    {
        $status = array_key_exists((string) $request->query('status'), self::STATUSES)
            ? (string) $request->query('status')
            : null;

        $innovations = ResearchInnovation::query()
            ->with('user')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->get();

        return view('research.innovations.index', [
            'innovations' => $innovations,
            'status' => $status,
            'statuses' => self::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['user_id'] = $request->user()->id;

        $innovation = ResearchInnovation::create($validated);

        return redirect()->route('research.innovations.index')
            ->with('status', 'Inovasi "'.$innovation->title.'" berhasil disimpan.');
    }

    public function update(Request $request, ResearchInnovation $innovation): RedirectResponse
    {
        $this->authorizeOwner($request, $innovation);
        $innovation->update($request->validate($this->rules()));

        return redirect()->route('research.innovations.index')
            ->with('status', 'Inovasi "'.$innovation->title.'" berhasil diperbarui.');
    }

    public function destroy(Request $request, ResearchInnovation $innovation): RedirectResponse
    {
        $this->authorizeOwner($request, $innovation);
        $title = $innovation->title;
        $innovation->delete();

        return redirect()->route('research.innovations.index')
            ->with('status', 'Inovasi "'.$title.'" telah dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'problem' => ['nullable', 'string', 'max:2000'],
            'solution' => ['nullable', 'string', 'max:2000'],
            'target_users' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:idea,prototype,validated,hki'],
            'description' => ['nullable', 'string', 'max:5000'],
            'potential' => ['nullable', 'string', 'max:2000'],
            'hki_number' => ['nullable', 'string', 'max:100'],
        ];
    }

    private function authorizeOwner(Request $request, ResearchInnovation $innovation): void
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $innovation->user_id === $user->id, 403);
    }
}
