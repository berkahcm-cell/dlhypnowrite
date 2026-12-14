<?php

namespace App\Http\Controllers;

use App\Models\PwaDevice;
use App\Models\PwaOfflineDownload;
use App\Models\PwaSyncLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PwaController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('pwa.index', [
            'devices' => PwaDevice::where('user_id', $user->id)->latest()->get(),
            'downloads' => PwaOfflineDownload::where('user_id', $user->id)->with('material')->latest()->get(),
            'syncLogs' => PwaSyncLog::where('user_id', $user->id)->latest()->take(10)->get(),
        ]);
    }

    public function registerDevice(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'device_id' => ['required', 'string', 'max:100'],
            'name' => ['nullable', 'string', 'max:120'],
            'browser' => ['nullable', 'string', 'max:120'],
            'platform' => ['nullable', 'string', 'max:120'],
            'subscription' => ['nullable', 'array'],
        ]);

        $device = PwaDevice::updateOrCreate(
            ['device_id' => $validated['device_id']],
            [
                'user_id' => $request->user()->id,
                'name' => $validated['name'] ?? null,
                'browser' => $validated['browser'] ?? null,
                'platform' => $validated['platform'] ?? null,
                'push_subscription' => $validated['subscription'] ?? null,
                'is_active' => true,
                'last_seen_at' => now(),
            ],
        );

        return response()->json(['ok' => true, 'device' => $device->only(['id', 'device_id', 'is_active'])]);
    }

    public function unregisterDevice(Request $request, PwaDevice $device): JsonResponse
    {
        abort_unless($device->user_id === $request->user()->id, 403);

        $device->update(['is_active' => false, 'push_subscription' => null]);

        return response()->json(['ok' => true]);
    }

    public function syncLog(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'device_id' => ['nullable', 'string', 'max:100'],
            'entity_type' => ['required', 'string', 'max:60'],
            'entity_id' => ['nullable', 'integer'],
            'action' => ['required', 'string', 'max:40'],
            'status' => ['required', 'in:pending,synced,failed,conflict'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        PwaSyncLog::create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        return response()->json(['ok' => true]);
    }
}
