<?php

namespace Tests\Feature;

use App\Enums\SubmissionStatus;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmissionWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_student_can_submit_assignment_and_version_is_recorded(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $assignment = Assignment::where('title', 'like', 'Cerpen Mini%')->firstOrFail();

        $this->actingAs($student)
            ->post(route('submissions.store', $assignment), [
                'content' => str_repeat('Tulisan saya tentang detail dan ingatan. ', 5),
            ])
            ->assertRedirect(route('assignments.show', $assignment));

        $submission = Submission::where('assignment_id', $assignment->id)
            ->where('user_id', $student->id)
            ->firstOrFail();

        $this->assertSame(SubmissionStatus::Submitted, $submission->status);
        $this->assertDatabaseCount('submission_versions', 1);
        $this->assertDatabaseHas('submission_versions', [
            'submission_id' => $submission->id,
            'version' => 1,
        ]);
    }

    public function test_lecturer_can_grade_submission(): void
    {
        $lecturer = User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();
        $assignment = Assignment::where('title', 'like', 'Refleksi Literasi%')->firstOrFail();
        $submission = Submission::where('assignment_id', $assignment->id)->firstOrFail();

        $this->actingAs($lecturer)
            ->post(route('submissions.grade', $submission), [
                'score' => 92,
                'feedback' => 'Refleksi yang jujur dan terstruktur.',
            ])
            ->assertRedirect(route('assignments.show', $assignment));

        $this->assertDatabaseHas('submissions', [
            'id' => $submission->id,
            'score' => 92,
            'status' => SubmissionStatus::Graded->value,
            'graded_by' => $lecturer->id,
        ]);
    }

    public function test_student_cannot_grade_own_submission(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $submission = Submission::firstOrFail();

        $this->actingAs($student)
            ->post(route('submissions.grade', $submission), [
                'score' => 100,
                'feedback' => 'Nilai sendiri.',
            ])
            ->assertForbidden();
    }
}
