<?php

namespace Tests\Feature;

use App\Enums\ResearchIdeaStatus;
use App\Models\ResearchIdea;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResearchIdeaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_student_can_create_and_submit_research_idea(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($student)
            ->post(route('research.ideas.store'), [
                'title' => 'Membaca kritis melalui jurnal visual',
                'background' => 'Mahasiswa membutuhkan strategi membaca yang lebih aktif.',
                'problem' => 'Pemahaman teks masih rendah.',
                'objective' => 'Menguji pengaruh jurnal visual terhadap pemahaman bacaan.',
                'novelty' => 'Kombinasi jurnal visual dan diskusi terstruktur.',
                'field' => 'Pendidikan Bahasa',
                'submit' => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('research_ideas', [
            'user_id' => $student->id,
            'title' => 'Membaca kritis melalui jurnal visual',
            'status' => ResearchIdeaStatus::Submitted->value,
        ]);
    }

    public function test_other_student_cannot_view_private_idea(): void
    {
        $other = User::factory()->create(['role' => 'student']);
        $idea = ResearchIdea::firstOrFail();

        $this->actingAs($other)
            ->get(route('research.ideas.show', $idea))
            ->assertForbidden();
    }

    public function test_lecturer_can_review_idea(): void
    {
        $lecturer = User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();
        $idea = ResearchIdea::firstOrFail();

        $this->actingAs($lecturer)
            ->post(route('research.ideas.review', $idea), [
                'status' => 'approved',
                'review_notes' => 'Layak dikembangkan menjadi proposal.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('research_ideas', [
            'id' => $idea->id,
            'status' => ResearchIdeaStatus::Approved->value,
            'reviewed_by' => $lecturer->id,
        ]);
    }
}
