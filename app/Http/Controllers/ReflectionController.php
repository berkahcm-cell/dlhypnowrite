<?php

namespace App\Http\Controllers;

use App\Models\Reflection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReflectionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $reflections = Reflection::query()
            ->when($user->isStudent(), fn ($q) => $q->where('user_id', $user->id))
            ->with(['user', 'classRoom.course'])
            ->latest()
            ->paginate(10);

        return view('reflections.index', [
            'reflections' => $reflections,
            'classes' => $user->enrolledClasses()->with('course')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'class_id' => ['nullable', 'exists:classes,id'],
            'prompt' => ['nullable', 'string', 'max:200'],
            'body' => ['required', 'string', 'min:20', 'max:10000'],
            'mood' => ['nullable', 'string', 'max:30'],
            'concentration_score' => ['nullable', 'integer', 'between:1,5'],
            'is_private' => ['nullable', 'boolean'],
        ]);

        if (! empty($validated['class_id'])) {
            $class = \App\Models\ClassRoom::findOrFail($validated['class_id']);
            abort_unless($user->canAccessClass($class), 403);
        }

        Reflection::create([
            ...$validated,
            'user_id' => $user->id,
            'is_private' => $request->boolean('is_private', true),
        ]);

        return back()->with('status', 'Refleksi tersimpan. Refleksi bersifat privat secara default.');
    }
}
