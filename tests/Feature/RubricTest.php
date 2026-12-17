<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Rubric;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RubricTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_lecturer_can_configure_weighted_rubric_and_weight_cannot_exceed_100(): void
    {
        $lecturer = $this->lecturer();
        $assignment = $this->assignment();

        $this->actingAs($lecturer)
            ->get(route('assignments.rubric.index', $assignment))
            ->assertOk();

        $this->actingAs($lecturer)
            ->post(route('assignments.rubric.store', $assignment), [
                'name' => 'Struktur',
                'weight' => 60,
                'description' => 'Organisasi dan alur.',
            ])
            ->assertRedirect();

        $this->actingAs($lecturer)
            ->from(route('assignments.rubric.index', $assignment))
            ->post(route('assignments.rubric.store', $assignment), [
                'name' => 'Bahasa',
                'weight' => 50,
            ])
            ->assertSessionHasErrors('weight');

        $this->actingAs($lecturer)
            ->post(route('assignments.rubric.store', $assignment), [
                'name' => 'Bahasa',
                'weight' => 40,
            ])
            ->assertRedirect();

        $rubric = $assignment->fresh()->rubric;
        $this->assertNotNull($rubric);
        $this->assertSame(2, $rubric->criteria()->count());
        $this->assertSame(100, (int) $rubric->criteria()->sum('weight'));

        $criterion = $rubric->criteria()->first();
        $this->actingAs($lecturer)
            ->delete(route('assignments.rubric.destroy', [$assignment, $criterion]))
            ->assertRedirect();
        $this->assertDatabaseMissing('rubric_criteria', ['id' => $criterion->id]);
    }

    public function test_lecturer_grades_with_rubric_and_student_sees_weighted_breakdown(): void
    {
        $lecturer = $this->lecturer();
        $assignment = $this->assignment();
        $rubric = Rubric::create(['assignment_id' => $assignment->id, 'name' => 'Rubrik Penilaian']);
        $content = $rubric->criteria()->create(['name' => 'Isi', 'weight' => 60, 'sort_order' => 1]);
        $language = $rubric->criteria()->create(['name' => 'Bahasa', 'weight' => 40, 'sort_order' => 2]);
        $submission = Submission::where('assignment_id', $assignment->id)->firstOrFail();
        $student = $submission->student;

        $this->actingAs($lecturer)
            ->post(route('submissions.grade', $submission), [
                'criteria_scores' => [
                    $content->id => 80,
                    $language->id => 90,
                ],
                'feedback' => 'Isi kuat, bahasa perlu sedikit perbaikan.',
            ])
            ->assertRedirect(route('assignments.show', $assignment));

        $submission->refresh();
        $this->assertEquals(84, (float) $submission->score);
        $this->assertSame('graded', $submission->status->value);
        $this->assertCount(2, $submission->assessmentDetails);
        $this->assertDatabaseHas('assessment_details', [
            'submission_id' => $submission->id,
            'rubric_criterion_id' => $content->id,
            'score' => 80,
        ]);

        $this->actingAs($student)
            ->get(route('assignments.show', $assignment))
            ->assertOk()
            ->assertSee('Rincian rubrik')
            ->assertSee('Isi')
            ->assertSee('84');
    }

    public function test_incomplete_rubric_falls_back_to_single_score(): void
    {
        $lecturer = $this->lecturer();
        $assignment = $this->assignment();
        $rubric = Rubric::create(['assignment_id' => $assignment->id, 'name' => 'Rubrik Penilaian']);
        $criterion = $rubric->criteria()->create(['name' => 'Isi', 'weight' => 50, 'sort_order' => 1]);
        $submission = Submission::where('assignment_id', $assignment->id)->firstOrFail();

        $this->actingAs($lecturer)
            ->from(route('assignments.show', $assignment))
            ->post(route('submissions.grade', $submission), [
                'criteria_scores' => [$criterion->id => 80],
                'feedback' => 'Belum lengkap.',
            ])
            ->assertSessionHasErrors('score');

        $this->actingAs($lecturer)
            ->post(route('submissions.grade', $submission), [
                'score' => 77,
                'feedback' => 'Dinilai dengan skor tunggal.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('submissions', ['id' => $submission->id, 'score' => 77]);
        $this->assertDatabaseMissing('assessment_details', ['submission_id' => $submission->id]);
    }

    public function test_student_cannot_open_rubric_editor(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($student)
            ->get(route('assignments.rubric.index', $this->assignment()))
            ->assertForbidden();
    }

    private function lecturer(): User
    {
        return User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();
    }

    private function assignment(): Assignment
    {
        return Assignment::where('title', 'like', 'Refleksi Literasi%')->firstOrFail();
    }
}
