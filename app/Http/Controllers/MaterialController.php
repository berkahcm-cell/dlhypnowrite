<?php

namespace App\Http\Controllers;

use App\Models\LearningMaterial;
use App\Models\MaterialProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MaterialController extends Controller
{
    public function show(Request $request, LearningMaterial $material): View
    {
        $user = $request->user();
        $class = $material->classRoom;

        abort_if($class && ! $user->canAccessClass($class), 403);
        abort_if(! $material->isPublished() && ! $user->isAdmin() && $material->created_by !== $user->id, 404);

        MaterialProgress::updateOrCreate(
            ['learning_material_id' => $material->id, 'user_id' => $user->id],
            ['progress' => 100, 'last_viewed_at' => now(), 'completed_at' => now()],
        );

        $material->load(['category', 'classRoom.course', 'creator']);

        return view('materials.show', compact('material'));
    }

    public function download(Request $request, LearningMaterial $material): StreamedResponse
    {
        $user = $request->user();
        $class = $material->classRoom;

        abort_if($class && ! $user->canAccessClass($class), 403);
        abort_if(! $material->file_path || ! Storage::disk('local')->exists($material->file_path), 404);

        return Storage::disk('local')->download($material->file_path, $material->slug.'.'.pathinfo($material->file_path, PATHINFO_EXTENSION));
    }
}
