<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Rubric;
use App\Models\RubricCriterion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RubricController extends Controller
{
    public function index(Request $request, Assignment $assignment): View
    {
        $this->authorizeManager($request, $assignment);
        $assignment->load(['classRoom.course', 'rubric.criteria']);
        $criteria = $assignment->rubric?->criteria ?? collect();

        return view('assignments.rubric', [
            'assignment' => $assignment,
            'criteria' => $criteria,
            'totalWeight' => $criteria->sum('weight'),
        ]);
    }

    public function store(Request $request, Assignment $assignment): RedirectResponse
    {
        $this->authorizeManager($request, $assignment);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'weight' => ['required', 'integer', 'min:1', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $rubric = Rubric::firstOrCreate(
            ['assignment_id' => $assignment->id],
            ['name' => 'Rubrik Penilaian'],
        );

        $currentWeight = (int) $rubric->criteria()->sum('weight');

        if ($currentWeight + (int) $validated['weight'] > 100) {
            return back()->withErrors([
                'weight' => 'Total bobot tidak boleh melebihi 100%. Sisa bobot saat ini: '.(100 - $currentWeight).'%.',
            ])->withInput();
        }

        $rubric->criteria()->create([
            'name' => $validated['name'],
            'weight' => $validated['weight'],
            'description' => $validated['description'] ?? null,
            'sort_order' => ((int) $rubric->criteria()->max('sort_order')) + 1,
        ]);

        return back()->with('status', 'Kriteria rubrik ditambahkan.');
    }

    public function destroy(Request $request, Assignment $assignment, RubricCriterion $criterion): RedirectResponse
    {
        $this->authorizeManager($request, $assignment);
        abort_unless($criterion->rubric?->assignment_id === $assignment->id, 404);

        $criterion->delete();

        return back()->with('status', 'Kriteria rubrik dihapus.');
    }

    private function authorizeManager(Request $request, Assignment $assignment): void
    {
        $user = $request->user();

        abort_unless(
            $user->isAdmin()
                || $assignment->created_by === $user->id
                || $assignment->classRoom?->lecturer_id === $user->id,
            403,
        );
    }
}
