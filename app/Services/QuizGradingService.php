<?php

namespace App\Services;

use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\DB;

class QuizGradingService
{
    /**
     * Grade and close an in-progress attempt. Existing answers are used as a
     * fallback so an expired attempt is never left open.
     */
    public function finalize(QuizAttempt $attempt, array $submittedAnswers = []): QuizAttempt
    {
        return DB::transaction(function () use ($attempt, $submittedAnswers) {
            $attempt->refresh();

            if ($attempt->status !== 'in_progress') {
                return $attempt;
            }

            $questions = $attempt->quiz->questions()->get();
            $existing = $attempt->answers()->get()->keyBy('quiz_question_id');
            $total = 0.0;
            $maxScore = 0.0;

            foreach ($questions as $question) {
                $maxScore += (float) $question->points;
                $answer = $submittedAnswers[$question->id]
                    ?? $existing->get($question->id)?->answer;

                if (is_array($answer)) {
                    $answer = $answer[0] ?? null;
                }

                $graded = $question->grade($answer);
                $total += $graded['points'];

                QuizAnswer::updateOrCreate(
                    [
                        'quiz_attempt_id' => $attempt->id,
                        'quiz_question_id' => $question->id,
                    ],
                    [
                        'answer' => $answer,
                        'is_correct' => $graded['is_correct'],
                        'points_awarded' => $graded['points'],
                    ],
                );
            }

            $attempt->update([
                'status' => 'submitted',
                'submitted_at' => now(),
                'score' => $total,
                'max_score' => $maxScore,
            ]);

            return $attempt->fresh()->load(['quiz', 'answers.question']);
        });
    }
}
