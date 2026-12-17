<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ResearchOpportunity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResearchOpportunityController extends Controller
{
    private const TYPES = [
        'grant' => 'Hibah',
        'competition' => 'Kompetisi',
        'seminar' => 'Seminar',
        'workshop' => 'Workshop',
        'call_for_papers' => 'Call for Papers',
        'scholarship' => 'Beasiswa',
    ];

    public function index(Request $request): View
    {
        $type = array_key_exists((string) $request->query('type'), self::TYPES)
            ? (string) $request->query('type')
            : null;

        $opportunities = ResearchOpportunity::query()
            ->with('creator')
            ->when($type, fn ($query) => $query->where('type', $type))
            ->orderByRaw('deadline IS NULL, deadline ASC')
            ->latest('id')
            ->get();

        return view('research.opportunities.index', [
            'opportunities' => $opportunities,
            'type' => $type,
            'types' => self::TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeManager($request);

        $validated = $request->validate($this->rules());
        $validated['created_by'] = $request->user()->id;
        $validated['verified_at'] = null;

        $opportunity = ResearchOpportunity::create($validated);

        return redirect()->route('research.opportunities.index')
            ->with('status', 'Peluang "'.$opportunity->title.'" berhasil ditambahkan.');
    }

    public function update(Request $request, ResearchOpportunity $opportunity): RedirectResponse
    {
        $this->authorizeOwner($request, $opportunity);
        $opportunity->update($request->validate($this->rules()));

        return redirect()->route('research.opportunities.index')
            ->with('status', 'Peluang "'.$opportunity->title.'" berhasil diperbarui.');
    }

    public function verify(Request $request, ResearchOpportunity $opportunity): RedirectResponse
    {
        $this->authorizeManager($request);
        $opportunity->update(['verified_at' => now()]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'event' => 'opportunity.verified',
            'subject_type' => ResearchOpportunity::class,
            'subject_id' => $opportunity->id,
            'description' => 'Memverifikasi peluang: '.$opportunity->title,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', 'Peluang "'.$opportunity->title.'" telah diverifikasi.');
    }

    public function destroy(Request $request, ResearchOpportunity $opportunity): RedirectResponse
    {
        $this->authorizeOwner($request, $opportunity);
        $title = $opportunity->title;
        $opportunity->delete();

        return redirect()->route('research.opportunities.index')
            ->with('status', 'Peluang "'.$title.'" telah dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'type' => ['required', 'in:grant,competition,seminar,workshop,call_for_papers,scholarship'],
            'organizer' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'requirements' => ['nullable', 'string', 'max:3000'],
            'deadline' => ['nullable', 'date'],
            'source_url' => ['nullable', 'url', 'max:2048'],
        ];
    }

    private function authorizeManager(Request $request): void
    {
        $user = $request->user();
        abort_unless($user->isLecturer() || $user->isAdmin(), 403);
    }

    private function authorizeOwner(Request $request, ResearchOpportunity $opportunity): void
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $opportunity->created_by === $user->id, 403);
    }
}
