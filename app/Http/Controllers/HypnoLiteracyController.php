<?php

namespace App\Http\Controllers;

use App\Models\AudioHistory;
use App\Models\HypnoContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HypnoLiteracyController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('hypno.index', [
            'contents' => HypnoContent::where('is_published', true)->orderBy('category')->get(),
            'histories' => AudioHistory::where('user_id', $user->id)
                ->with('content')
                ->latest('played_at')
                ->take(8)
                ->get(),
        ]);
    }

    public function record(Request $request, HypnoContent $content): JsonResponse
    {
        abort_unless($content->is_published, 404);

        $validated = $request->validate([
            'played_seconds' => ['nullable', 'integer', 'min:0', 'max:86400'],
        ]);

        AudioHistory::create([
            'user_id' => $request->user()->id,
            'hypno_content_id' => $content->id,
            'played_seconds' => $validated['played_seconds'] ?? 0,
            'played_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }
}
