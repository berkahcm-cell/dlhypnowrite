<?php

namespace Tests\Feature;

use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_student_can_start_quiz_and_submit_answers_for_automatic_grading(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $quiz = Quiz::where('title', 'like', 'Kuis Pemahaman%')->firstOrFail();
        $questions = $quiz->questions()->get();

        $this->actingAs($student)
            ->post(route('quizzes.start', $quiz))
            ->assertRedirect();

        $attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $student->id)
            ->latest()
            ->firstOrFail();

        $this->assertSame('in_progress', $attempt->status);

        $this->actingAs($student)
            ->get(route('quizzes.take', [$quiz, $attempt]))
            ->assertOk()
            ->assertSee($questions->first()->question);

        $answers = [];
        foreach ($questions as $question) {
            $answers[$question->id] = $question->type === 'short_answer'
                ? explode('|', (string) $question->correct_answer)[0]
                : $question->correct_answer;
        }

        $this->actingAs($student)
            ->post(route('quizzes.submit', [$quiz, $attempt]), ['answers' => $answers])
            ->assertRedirect(route('quizzes.result', [$quiz, $attempt]));

        $attempt->refresh();
        $this->assertSame('submitted', $attempt->status);
        $this->assertSame(100.0, (float) $attempt->score);
        $this->assertSame(100.0, (float) $attempt->max_score);
        $this->assertSame($questions->count(), QuizAnswer::where('quiz_attempt_id', $attempt->id)->count());
        $this->assertSame(4, QuizAnswer::where('quiz_attempt_id', $attempt->id)->where('is_correct', true)->count());
    }

    public function test_attempt_limit_is_enforced(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $quiz = Quiz::where('title', 'like', 'Kuis Pemahaman%')->firstOrFail();
        $quiz->update(['max_attempts' => 1]);

        $this->actingAs($student)->post(route('quizzes.start', $quiz));
        $attempt = QuizAttempt::where('quiz_id', $quiz->id)->where('user_id', $student->id)->firstOrFail();
        $this->actingAs($student)->post(route('quizzes.submit', [$quiz, $attempt]), ['answers' => []]);

        $this->actingAs($student)
            ->from(route('quizzes.show', $quiz))
            ->post(route('quizzes.start', $quiz))
            ->assertRedirect(route('quizzes.show', $quiz))
            ->assertSessionHasErrors('quiz');

        $this->assertSame(1, QuizAttempt::where('quiz_id', $quiz->id)->where('user_id', $student->id)->count());
    }

    public function test_student_cannot_open_another_students_attempt(): void
    {
        $other = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $owner = User::where('email', 'bagas@dlhypnowrite.test')->firstOrFail();
        $quiz = Quiz::where('title', 'like', 'Kuis Pemahaman%')->firstOrFail();
        $attempt = QuizAttempt::where('quiz_id', $quiz->id)->where('user_id', $owner->id)->firstOrFail();

        $this->actingAs($other)
            ->get(route('quizzes.take', [$quiz, $attempt]))
            ->assertForbidden();
    }

    public function test_expired_attempt_is_finalized_on_access(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $quiz = Quiz::where('title', 'like', 'Kuis Pemahaman%')->firstOrFail();
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $student->id,
            'attempt_number' => 1,
            'status' => 'in_progress',
            'started_at' => now()->subMinutes(20),
            'expires_at' => now()->subMinute(),
        ]);

        $this->actingAs($student)
            ->get(route('quizzes.take', [$quiz, $attempt]))
            ->assertRedirect(route('quizzes.result', [$quiz, $attempt]));

        $this->assertSame('submitted', $attempt->fresh()->status);
    }

    public function test_student_cannot_view_quiz_results_and_lecturer_can(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $lecturer = User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();
        $quiz = Quiz::where('title', 'like', 'Kuis Pemahaman%')->firstOrFail();

        $this->actingAs($student)->get(route('quizzes.results', $quiz))->assertForbidden();

        $this->actingAs($lecturer)
            ->get(route('quizzes.results', $quiz))
            ->assertOk()
            ->assertSee('Rekap hasil quiz')
            ->assertSee('Bagas Pratama');
    }

    public function test_lecturer_can_export_quiz_results_in_three_formats(): void
    {
        $lecturer = User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();
        $quiz = Quiz::where('title', 'like', 'Kuis Pemahaman%')->firstOrFail();

        foreach (['pdf' => 'application/pdf', 'xlsx' => 'spreadsheetml', 'csv' => 'text/csv'] as $format => $contentType) {
            $response = $this->actingAs($lecturer)
                ->get(route('quizzes.results.export', [$quiz, $format]));

            $response->assertOk();
            $this->assertStringContainsString($contentType, (string) $response->headers->get('content-type'));
        }
    }
}
