<?php

namespace Tests\Feature;

use App\Models\ResearchInnovation;
use App\Models\ResearchOpportunity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InnovationOpportunityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_student_sees_seeded_innovation_and_opportunity_pages(): void
    {
        $student = $this->student('alya');

        $this->actingAs($student)
            ->get(route('research.innovations.index'))
            ->assertOk()
            ->assertSee('PWA Literasi Kreatif Terintegrasi');

        $this->actingAs($student)
            ->get(route('research.opportunities.index'))
            ->assertOk()
            ->assertSee('Hibah Penelitian Pendidikan 2027')
            ->assertSee('Terverifikasi');
    }

    public function test_student_can_manage_own_innovation_but_not_other_students(): void
    {
        $owner = $this->student('alya');
        $other = $this->student('bagas');

        $this->actingAs($owner)
            ->post(route('research.innovations.store'), [
                'title' => 'Kamus Digital Bahasa Daerah',
                'status' => 'idea',
                'problem' => 'Leksikon daerah belum terdokumentasi.',
                'solution' => 'Kamus berbasis web dengan pencarian.',
                'target_users' => 'Guru dan pelajar',
            ])
            ->assertRedirect(route('research.innovations.index'));

        $innovation = ResearchInnovation::where('title', 'Kamus Digital Bahasa Daerah')->firstOrFail();
        $this->assertSame($owner->id, $innovation->user_id);

        $this->actingAs($other)
            ->put(route('research.innovations.update', $innovation), [
                'title' => 'Diubah orang lain',
                'status' => 'idea',
            ])
            ->assertForbidden();

        $this->actingAs($other)
            ->delete(route('research.innovations.destroy', $innovation))
            ->assertForbidden();

        $this->actingAs($owner)
            ->put(route('research.innovations.update', $innovation), [
                'title' => 'Kamus Digital Bahasa Daerah v2',
                'status' => 'prototype',
                'hki_number' => 'EC00202600001',
            ])
            ->assertRedirect(route('research.innovations.index'));

        $this->assertDatabaseHas('research_innovations', [
            'id' => $innovation->id,
            'title' => 'Kamus Digital Bahasa Daerah v2',
            'status' => 'prototype',
            'hki_number' => 'EC00202600001',
        ]);

        $this->actingAs($owner)
            ->delete(route('research.innovations.destroy', $innovation))
            ->assertRedirect(route('research.innovations.index'));

        $this->assertDatabaseMissing('research_innovations', ['id' => $innovation->id]);
    }

    public function test_lecturer_can_create_verify_and_delete_opportunity_but_student_cannot(): void
    {
        $lecturer = $this->lecturer();
        $student = $this->student('alya');

        $this->actingAs($student)
            ->post(route('research.opportunities.store'), [
                'title' => 'Peluang Buatan Mahasiswa',
                'type' => 'grant',
            ])
            ->assertForbidden();

        $this->actingAs($lecturer)
            ->post(route('research.opportunities.store'), [
                'title' => 'Lomba Menulis Esai 2027',
                'type' => 'competition',
                'organizer' => 'Asosiasi Penulis',
                'description' => 'Kompetisi esai tingkat nasional.',
                'requirements' => 'Esai 1500 kata.',
                'deadline' => now()->addMonth()->toDateString(),
                'source_url' => 'https://example.org/lomba-esai',
            ])
            ->assertRedirect(route('research.opportunities.index'));

        $opportunity = ResearchOpportunity::where('title', 'Lomba Menulis Esai 2027')->firstOrFail();
        $this->assertNull($opportunity->verified_at);

        $this->actingAs($student)
            ->post(route('research.opportunities.verify', $opportunity))
            ->assertForbidden();

        $this->actingAs($lecturer)
            ->post(route('research.opportunities.verify', $opportunity))
            ->assertRedirect();

        $this->assertNotNull($opportunity->fresh()->verified_at);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $lecturer->id,
            'event' => 'opportunity.verified',
        ]);

        $this->actingAs($student)
            ->delete(route('research.opportunities.destroy', $opportunity))
            ->assertForbidden();

        $this->actingAs($lecturer)
            ->delete(route('research.opportunities.destroy', $opportunity))
            ->assertRedirect(route('research.opportunities.index'));

        $this->assertDatabaseMissing('research_opportunities', ['id' => $opportunity->id]);
    }

    private function lecturer(): User
    {
        return User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();
    }

    private function student(string $name): User
    {
        return User::where('email', $name.'@dlhypnowrite.test')->firstOrFail();
    }
}
