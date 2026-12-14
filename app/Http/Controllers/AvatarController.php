<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AvatarController extends Controller
{
    public function show(User $user): StreamedResponse
    {
        abort_unless(
            $user->avatar_path
                && str_starts_with($user->avatar_path, 'avatars/')
                && Storage::disk('public')->exists($user->avatar_path),
            404,
        );

        return Storage::disk('public')->response($user->avatar_path, null, [
            'Cache-Control' => 'public, max-age=300',
        ]);
    }
}
