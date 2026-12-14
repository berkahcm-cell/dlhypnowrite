<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(15);

        return view('notifications.index', [
            'notifications' => $notifications,
            'unreadCount' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    public function read(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()
            ->notifications()
            ->whereKey($id)
            ->firstOrFail();

        $notification->markAsRead();

        $url = $notification->data['url'] ?? route('notifications.index');

        return redirect()->to($url);
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('status', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function preferences(Request $request): View
    {
        return view('notifications.preferences', [
            'user' => $request->user(),
            'categories' => User::NOTIFICATION_CATEGORIES,
        ]);
    }

    public function updatePreferences(Request $request): RedirectResponse
    {
        $selected = $request->input('categories', []);

        abort_unless(is_array($selected), 422);

        $categories = [];

        foreach (array_keys(User::NOTIFICATION_CATEGORIES) as $category) {
            $categories[$category] = in_array($category, $selected, true);
        }

        $request->user()->update([
            'notification_preferences' => [
                'categories' => $categories,
                'email' => $request->boolean('email'),
            ],
        ]);

        return back()->with('status', 'Preferensi notifikasi berhasil disimpan.');
    }
}
