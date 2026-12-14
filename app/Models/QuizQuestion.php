<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizQuestion extends Model
{
    protected $fillable = [
        'quiz_id', 'type', 'question', 'options', 'correct_answer',
        'points', 'explanation', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'points' => 'decimal:2',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class);
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'true_false' => 'Benar/Salah',
            'short_answer' => 'Jawaban Singkat',
            default => 'Pilihan Ganda',
        };
    }

    /**
     * Grade one submitted answer.
     *
     * @return array{is_correct: bool, points: float}
     */
    public function grade(mixed $answer): array
    {
        $isCorrect = match ($this->type) {
            'multiple_choice' => $this->gradeChoice($answer),
            'true_false' => $this->gradeTrueFalse($answer),
            'short_answer' => $this->gradeShortAnswer($answer),
            default => false,
        };

        return [
            'is_correct' => $isCorrect,
            'points' => $isCorrect ? (float) $this->points : 0.0,
        ];
    }

    public function answerLabel(mixed $answer): string
    {
        if ($answer === null || $answer === '') {
            return 'Tidak dijawab';
        }

        if ($this->type === 'multiple_choice') {
            $index = (int) $answer;

            return $this->options[$index] ?? ('Opsi '.((int) $index + 1));
        }

        if ($this->type === 'true_false') {
            return in_array((string) $answer, ['true', '1', 'benar'], true) ? 'Benar' : 'Salah';
        }

        return (string) $answer;
    }

    public function correctAnswerLabel(): string
    {
        if ($this->type === 'short_answer') {
            return str_replace('|', ' / ', (string) $this->correct_answer);
        }

        return $this->answerLabel($this->correct_answer);
    }

    private function gradeChoice(mixed $answer): bool
    {
        return $answer !== null && $answer !== '' && (string) $answer === (string) $this->correct_answer;
    }

    private function gradeTrueFalse(mixed $answer): bool
    {
        return $answer !== null
            && $answer !== ''
            && $this->normalizeBoolean($answer) === $this->normalizeBoolean($this->correct_answer);
    }

    private function gradeShortAnswer(mixed $answer): bool
    {
        if ($answer === null || trim((string) $answer) === '') {
            return false;
        }

        $accepted = array_filter(array_map(
            fn (string $value) => $this->normalizeText($value),
            explode('|', (string) $this->correct_answer),
        ), fn (string $value) => $value !== '');

        return in_array($this->normalizeText((string) $answer), $accepted, true);
    }

    private function normalizeBoolean(mixed $value): string
    {
        return in_array(strtolower(trim((string) $value)), ['true', '1', 'benar', 'ya'], true) ? 'true' : 'false';
    }

    private function normalizeText(string $value): string
    {
        return mb_strtolower(preg_replace('/\s+/', ' ', trim($value)));
    }
}
