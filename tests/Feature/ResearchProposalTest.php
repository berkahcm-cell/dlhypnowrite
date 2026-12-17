<?php

namespace Tests\Feature;

use App\Models\ResearchProposal;
use App\Models\ResearchProposalSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResearchProposalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_student_can_create_proposal_with_all_sections(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($student)
            ->post(route('research.proposals.store'), [
                'title' => 'Pengaruh Latihan Fokus terhadap Kesiapan Menulis',
                'abstract' => 'Penelitian ini menguji latihan fokus singkat sebelum menulis.',
            ])
            ->assertRedirect();

        $proposal = ResearchProposal::where('title', 'like', 'Pengaruh Latihan Fokus%')->firstOrFail();

        $this->assertSame($student->id, $proposal->user_id);
        $this->assertSame('draft', $proposal->status);
        $this->assertSame(13, $proposal->sections()->count());
        $this->assertDatabaseHas('research_proposal_sections', [
            'research_proposal_id' => $proposal->id,
            'key' => 'abstract',
        ]);
    }

    public function test_student_can_save_and_submit_proposal(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $proposal = $this->makeProposal($student);

        $this->actingAs($student)
            ->put(route('research.proposals.update', $proposal), [
                'title' => 'Judul Proposal yang Diperbarui',
                'abstract' => 'Abstrak baru.',
                'sections' => [
                    'background' => 'Latar belakang yang lengkap.',
                    'methodology' => 'Metode kuantitatif dengan kuasi-eksperimen.',
                ],
                'action' => 'submit',
            ])
            ->assertRedirect();

        $proposal->refresh();
        $this->assertSame('submitted', $proposal->status);
        $this->assertNotNull($proposal->submitted_at);
        $this->assertDatabaseHas('research_proposal_sections', [
            'research_proposal_id' => $proposal->id,
            'key' => 'methodology',
            'content' => 'Metode kuantitatif dengan kuasi-eksperimen.',
        ]);
    }

    public function test_other_student_cannot_open_or_update_proposal(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $other = User::where('email', 'bagas@dlhypnowrite.test')->firstOrFail();
        $proposal = $this->makeProposal($student);

        $this->actingAs($other)
            ->get(route('research.proposals.edit', $proposal))
            ->assertForbidden();

        $this->actingAs($other)
            ->put(route('research.proposals.update', $proposal), [
                'title' => 'Diubah oleh orang lain',
                'action' => 'save',
            ])
            ->assertForbidden();
    }

    public function test_lecturer_can_review_proposal(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $lecturer = User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();
        $proposal = $this->makeProposal($student);
        $proposal->update(['status' => 'submitted', 'submitted_at' => now()]);

        $this->actingAs($lecturer)
            ->post(route('research.proposals.review', $proposal), [
                'status' => 'approved',
                'review_notes' => 'Proposal layak dilanjutkan ke tahap proyek.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('research_proposals', [
            'id' => $proposal->id,
            'status' => 'approved',
            'reviewer_id' => $lecturer->id,
        ]);
    }

    public function test_proposal_can_be_exported_as_pdf_and_docx(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $proposal = $this->makeProposal($student);

        foreach (['pdf' => 'application/pdf', 'docx' => 'wordprocessingml'] as $format => $contentType) {
            $response = $this->actingAs($student)
                ->get(route('research.proposals.export', [$proposal, $format]));

            $response->assertOk();
            $this->assertStringContainsString($contentType, (string) $response->headers->get('content-type'));
        }
    }

    private function makeProposal(User $student): ResearchProposal
    {
        $proposal = ResearchProposal::create([
            'user_id' => $student->id,
            'title' => 'Proposal Uji',
            'status' => 'draft',
        ]);

        ResearchProposalSection::create([
            'research_proposal_id' => $proposal->id,
            'key' => 'background',
            'title' => 'Latar Belakang',
            'sort_order' => 2,
        ]);

        return $proposal;
    }
}
