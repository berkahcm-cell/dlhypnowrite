<?php

namespace App\Http\Controllers;

use App\Models\ResearchActivityLog;
use App\Models\ResearchIdea;
use App\Models\ResearchProposal;
use App\Models\ResearchProposalSection;
use App\Services\ProposalExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResearchProposalController extends Controller
{
    public const SECTIONS = [
        'abstract' => 'Abstrak',
        'background' => 'Latar Belakang',
        'problem_identification' => 'Identifikasi Masalah',
        'problem_statement' => 'Rumusan Masalah',
        'objective' => 'Tujuan',
        'benefit' => 'Manfaat',
        'literature_review' => 'Tinjauan Pustaka',
        'framework' => 'Kerangka Pemikiran',
        'methodology' => 'Metodologi',
        'schedule' => 'Jadwal',
        'budget' => 'Anggaran',
        'bibliography' => 'Daftar Pustaka',
        'appendix' => 'Lampiran',
    ];

    public function index(Request $request): View
    {
        $user = $request->user();

        $proposals = ResearchProposal::query()
            ->with(['user', 'idea'])
            ->when($user->isStudent(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->paginate(10);

        return view('research.proposals.index', compact('proposals'));
    }

    public function create(Request $request): View
    {
        return view('research.proposals.create', [
            'ideas' => ResearchIdea::where('user_id', $request->user()->id)
                ->whereIn('status', ['submitted', 'reviewed', 'approved', 'developed'])
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'research_idea_id' => ['nullable', 'exists:research_ideas,id'],
            'title' => ['required', 'string', 'max:255'],
            'abstract' => ['nullable', 'string', 'max:5000'],
        ]);

        if (! empty($validated['research_idea_id'])) {
            $idea = ResearchIdea::findOrFail($validated['research_idea_id']);
            abort_unless($idea->user_id === $request->user()->id || $request->user()->isLecturer(), 403);
        }

        $proposal = ResearchProposal::create([
            'research_idea_id' => $validated['research_idea_id'] ?? null,
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'abstract' => $validated['abstract'] ?? null,
            'status' => 'draft',
        ]);

        foreach (self::SECTIONS as $key => $title) {
            ResearchProposalSection::create([
                'research_proposal_id' => $proposal->id,
                'key' => $key,
                'title' => $title,
                'content' => $key === 'abstract' ? ($validated['abstract'] ?? null) : null,
                'sort_order' => array_search($key, array_keys(self::SECTIONS), true) + 1,
            ]);
        }

        ResearchActivityLog::create([
            'user_id' => $request->user()->id,
            'subject_type' => ResearchProposal::class,
            'subject_id' => $proposal->id,
            'action' => 'proposal.created',
            'description' => 'Membuat proposal penelitian: '.$proposal->title,
        ]);

        return redirect()->route('research.proposals.edit', $proposal)
            ->with('status', 'Proposal dibuat. Lengkapi bagian-bagian proposal.');
    }

    public function edit(Request $request, ResearchProposal $proposal): View
    {
        $this->authorizeView($request, $proposal);

        return view('research.proposals.edit', [
            'proposal' => $proposal->load(['sections', 'user', 'idea']),
            'sectionTitles' => self::SECTIONS,
        ]);
    }

    public function update(Request $request, ResearchProposal $proposal): RedirectResponse
    {
        $this->authorizeView($request, $proposal);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'abstract' => ['nullable', 'string', 'max:5000'],
            'sections' => ['nullable', 'array'],
            'sections.*' => ['nullable', 'string', 'max:50000'],
            'action' => ['required', 'in:save,submit'],
        ]);

        $proposal->update([
            'title' => $validated['title'],
            'abstract' => $validated['abstract'] ?? null,
        ]);

        ResearchProposalSection::updateOrCreate(
            ['research_proposal_id' => $proposal->id, 'key' => 'abstract'],
            [
                'title' => self::SECTIONS['abstract'],
                'content' => $validated['abstract'] ?? null,
                'sort_order' => 1,
            ],
        );

        foreach ($validated['sections'] ?? [] as $key => $content) {
            if ($key === 'abstract') {
                continue;
            }

            if (! array_key_exists($key, self::SECTIONS)) {
                continue;
            }

            ResearchProposalSection::updateOrCreate(
                ['research_proposal_id' => $proposal->id, 'key' => $key],
                [
                    'title' => self::SECTIONS[$key],
                    'content' => $content,
                    'sort_order' => array_search($key, array_keys(self::SECTIONS), true) + 1,
                ],
            );
        }

        if ($validated['action'] === 'submit' && in_array($proposal->status, ['draft', 'revision_requested'], true)) {
            $proposal->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);
        }

        return back()->with('status', $validated['action'] === 'submit' ? 'Proposal diajukan untuk review.' : 'Draft proposal tersimpan.');
    }

    public function review(Request $request, ResearchProposal $proposal): RedirectResponse
    {
        abort_unless($request->user()->isLecturer() || $request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:reviewed,approved,revision_requested'],
            'review_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $proposal->update([
            'status' => $validated['status'],
            'review_notes' => $validated['review_notes'] ?? null,
            'reviewer_id' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        ResearchActivityLog::create([
            'user_id' => $request->user()->id,
            'subject_type' => ResearchProposal::class,
            'subject_id' => $proposal->id,
            'action' => 'proposal.reviewed',
            'description' => 'Meninjau proposal: '.$proposal->title,
        ]);

        return back()->with('status', 'Review proposal berhasil disimpan.');
    }

    public function export(
        Request $request,
        ResearchProposal $proposal,
        string $format,
        ProposalExportService $exporter,
    ): \Symfony\Component\HttpFoundation\Response {
        $this->authorizeView($request, $proposal);
        abort_unless(in_array($format, ['pdf', 'docx'], true), 404);

        return match ($format) {
            'pdf' => $exporter->pdf($proposal),
            'docx' => $exporter->docx($proposal),
        };
    }

    private function authorizeView(Request $request, ResearchProposal $proposal): void
    {
        $user = $request->user();

        abort_unless($user->isAdmin() || $user->isLecturer() || $proposal->user_id === $user->id, 403);
    }
}
