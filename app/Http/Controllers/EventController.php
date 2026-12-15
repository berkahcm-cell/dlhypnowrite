<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use App\Notifications\EventRegisteredNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $type = in_array($request->query('type'), ['workshop', 'seminar'], true)
            ? $request->query('type')
            : null;

        $upcoming = Event::query()
            ->published()
            ->upcoming()
            ->when($type, fn ($query) => $query->where('type', $type))
            ->withCount(['activeRegistrations as active_registrations_count'])
            ->orderBy('starts_at')
            ->get();

        $past = Event::query()
            ->where(function ($query) {
                $query->where('status', 'completed')
                    ->orWhere(fn ($query) => $query->whereIn('status', ['published', 'cancelled'])->where('ends_at', '<', now()));
            })
            ->when($type, fn ($query) => $query->where('type', $type))
            ->withCount(['activeRegistrations as active_registrations_count'])
            ->orderByDesc('starts_at')
            ->take(9)
            ->get();

        $myRegistrations = $request->user()
            ? $request->user()->eventRegistrations()->get()->keyBy('event_id')
            : collect();

        return view('events.index', compact('upcoming', 'past', 'myRegistrations', 'type'));
    }

    public function show(Request $request, Event $event): View
    {
        $this->authorizeVisibility($request->user(), $event);

        $registration = $request->user()
            ? $request->user()->eventRegistrations()->where('event_id', $event->id)->first()
            : null;

        $activeCount = $event->activeRegistrations()->count();
        $remaining = $event->capacity !== null ? max(0, $event->capacity - $activeCount) : null;
        $isManager = $this->isManager($request->user(), $event);
        $canSeeMeeting = $isManager || ($registration && $registration->isActive());

        return view('events.show', compact(
            'event', 'registration', 'activeCount', 'remaining', 'isManager', 'canSeeMeeting',
        ));
    }

    public function poster(Request $request, Event $event): StreamedResponse
    {
        $this->authorizeVisibility($request->user(), $event);

        abort_unless(
            $event->poster_path
                && str_starts_with($event->poster_path, 'events/')
                && Storage::disk('public')->exists($event->poster_path),
            404,
        );

        return Storage::disk('public')->response($event->poster_path, null, [
            'Cache-Control' => 'public, max-age=300',
        ]);
    }

    public function register(Request $request, Event $event): RedirectResponse
    {
        $user = $request->user();
        abort_unless($event->isPubliclyVisible(), 404);

        if (! $event->isRegistrationOpen()) {
            return back()->withErrors(['event' => 'Pendaftaran sudah ditutup atau agenda belum dibuka.']);
        }

        try {
            $registration = DB::transaction(function () use ($event, $user) {
                $locked = Event::query()->whereKey($event->id)->lockForUpdate()->firstOrFail();
                $existing = EventRegistration::query()
                    ->where('event_id', $locked->id)
                    ->where('user_id', $user->id)
                    ->first();

                if ($existing && $existing->isActive()) {
                    throw new RuntimeException('Anda sudah terdaftar pada agenda ini.');
                }

                if ($locked->capacity !== null && $locked->activeRegistrations()->count() >= $locked->capacity) {
                    throw new RuntimeException('Kuota peserta agenda ini sudah penuh.');
                }

                if ($existing) {
                    $existing->update([
                        'status' => 'registered',
                        'registered_at' => now(),
                        'attended_at' => null,
                    ]);

                    return $existing;
                }

                return EventRegistration::create([
                    'event_id' => $locked->id,
                    'user_id' => $user->id,
                    'status' => 'registered',
                    'registered_at' => now(),
                ]);
            });
        } catch (RuntimeException $exception) {
            return back()->withErrors(['event' => $exception->getMessage()]);
        }

        try {
            $user->notify(new EventRegisteredNotification($event, $registration));
        } catch (\Throwable $exception) {
            report($exception);
        }

        return redirect()->route('events.show', $event->slug)
            ->with('status', 'Pendaftaran berhasil. Kode tiket Anda: '.$registration->registration_code);
    }

    public function cancel(Request $request, Event $event): RedirectResponse
    {
        $registration = $request->user()
            ->eventRegistrations()
            ->where('event_id', $event->id)
            ->firstOrFail();

        abort_unless($registration->isActive(), 404);

        if ($event->starts_at->isPast()) {
            return back()->withErrors(['event' => 'Agenda sudah dimulai sehingga pendaftaran tidak dapat dibatalkan.']);
        }

        $registration->update([
            'status' => 'cancelled',
            'attended_at' => null,
        ]);

        return back()->with('status', 'Pendaftaran agenda dibatalkan.');
    }

    public function mine(Request $request): View
    {
        $registrations = $request->user()
            ->eventRegistrations()
            ->with('event')
            ->get()
            ->sortByDesc(fn (EventRegistration $registration) => $registration->event?->starts_at)
            ->values();

        return view('events.mine', compact('registrations'));
    }

    private function authorizeVisibility(?User $user, Event $event): void
    {
        if ($event->isPubliclyVisible() || $this->isManager($user, $event)) {
            return;
        }

        abort(404);
    }

    private function isManager(?User $user, Event $event): bool
    {
        return $user !== null
            && ($user->isAdmin() || $user->isLecturer() || $event->created_by === $user->id);
    }
}
