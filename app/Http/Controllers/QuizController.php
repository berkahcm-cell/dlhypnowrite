<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\QuizGradingService;
use App\Services\ReportExporter;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class QuizController extends Controller
{
    public function __construct(
        private readonly QuizGradingService $grading,
        private readonly ReportService $reports,
        private readonly ReportExporter $exporter,
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        $quizzes = Quiz::query()
            ->with('classRoom.course')
            ->withCount('questions')
            ->when($user->isStudent(), function ($q) use ($user) {
                $classIds = $user->enrolledClasses()->pluck('classes.id');
                $q->whereIn('class_id', $classIds)
                    ->where('is_published', true)
                    ->with(['attempts' => fn ($q) => $q->where('user_id', $user->id)->latest()]);
            }, function ($q) use ($user) {
                $q->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id)
                        ->orWhereHas('classRoom', fn ($q) => $q->where('lecturer_id', $user->id));
                })->withCount('attempts');
            })
            ->latest()
            ->paginate(9);

        return view('quizzes.index', compact('quizzes'));
    }

    public function show(Request $request, Quiz $quiz): View
    {
        $user = $request->user();
        $class = $quiz->classRoom;

        if ($user->isStudent()) {
            abort_unless($user->isEnrolledIn($class), 403);
            abort_unless($quiz->is_published, 404);
        } else {
            $this->ensureManager($user, $quiz);
        }

        $attempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $activeAttempt = $attempts->firstWhere('status', 'in_progress');
        $bestScore = $attempts->where('status', 'submitted')->max('score');

        return view('quizzes.show', [
            'quiz' => $quiz->loadCount('questions')->load('classRoom.course'),
            'attempts' => $attempts,
            'activeAttempt' => $activeAttempt,
            'attemptsUsed' => $attempts->where('status', 'submitted')->count(),
            'bestScore' => $bestScore,
        ]);
    }

    public function start(Request $request, Quiz $quiz): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isStudent() && $user->isEnrolledIn($quiz->classRoom), 403);
        abort_unless($quiz->is_published, 404);

        if (! $quiz->isAvailable()) {
            return back()->withErrors(['quiz' => 'Quiz belum tersedia atau sudah melewati batas waktu.']);
        }

        if ($quiz->questions()->count() === 0) {
            return back()->withErrors(['quiz' => 'Quiz belum memiliki soal.']);
        }

        $activeAttempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->latest()
            ->first();

        if ($activeAttempt) {
            if (! $activeAttempt->isExpired()) {
                return redirect()->route('quizzes.take', [$quiz, $activeAttempt]);
            }

            $this->grading->finalize($activeAttempt);
        }

        $submittedCount = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->where('status', 'submitted')
            ->count();

        if ($submittedCount >= $quiz->max_attempts) {
            return back()->withErrors(['quiz' => 'Batas percobaan quiz telah tercapai.']);
        }

        $lastAttemptNumber = (int) QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->max('attempt_number');

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'attempt_number' => $lastAttemptNumber + 1,
            'status' => 'in_progress',
            'started_at' => now(),
            'expires_at' => $quiz->duration_minutes ? now()->addMinutes($quiz->duration_minutes) : null,
            'max_score' => (float) $quiz->questions()->sum('points'),
        ]);

        return redirect()->route('quizzes.take', [$quiz, $attempt]);
    }

    public function take(Request $request, Quiz $quiz, QuizAttempt $attempt): View|RedirectResponse
    {
        $this->ensureAttemptBelongsToQuiz($attempt, $quiz);
        abort_unless($attempt->user_id === $request->user()->id, 403);
        abort_unless($request->user()->isEnrolledIn($quiz->classRoom), 403);

        if ($attempt->status !== 'in_progress') {
            return redirect()->route('quizzes.result', [$quiz, $attempt]);
        }

        if ($attempt->isExpired()) {
            $this->grading->finalize($attempt);

            return redirect()->route('quizzes.result', [$quiz, $attempt])
                ->with('status', 'Waktu habis. Jawaban yang tersedia telah dinilai.');
        }

        $answers = $attempt->answers()->get()->keyBy('quiz_question_id');

        return view('quizzes.take', [
            'quiz' => $quiz->load('classRoom.course'),
            'attempt' => $attempt,
            'questions' => $quiz->questions()->get(),
            'answers' => $answers,
            'remainingSeconds' => $attempt->expires_at ? $attempt->remainingSeconds() : null,
        ]);
    }

    public function submit(Request $request, Quiz $quiz, QuizAttempt $attempt): RedirectResponse
    {
        $this->ensureAttemptBelongsToQuiz($attempt, $quiz);
        abort_unless($attempt->user_id === $request->user()->id, 403);
        abort_unless($request->user()->isEnrolledIn($quiz->classRoom), 403);

        if ($attempt->status !== 'in_progress') {
            return redirect()->route('quizzes.result', [$quiz, $attempt]);
        }

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'string', 'max:5000'],
        ]);

        $wasInProgress = $attempt->status === 'in_progress';
        $finalized = $this->grading->finalize($attempt, $validated['answers'] ?? []);

        if ($wasInProgress) {
            ActivityLog::create([
                'user_id' => $request->user()->id,
                'event' => 'quiz.submitted',
                'subject_type' => QuizAttempt::class,
                'subject_id' => $attempt->id,
                'description' => 'Menyelesaikan quiz: '.$quiz->title.' (nilai '.$finalized->score.'/'.$finalized->max_score.')',
                'ip_address' => $request->ip(),
            ]);
        }

        return redirect()->route('quizzes.result', [$quiz, $attempt])
            ->with('status', 'Jawaban terkirim dan telah dinilai otomatis.');
    }

    public function result(Request $request, Quiz $quiz, QuizAttempt $attempt): View|RedirectResponse
    {
        $this->ensureAttemptBelongsToQuiz($attempt, $quiz);
        $this->ensureResultAccess($request, $quiz, $attempt);

        if ($attempt->status === 'in_progress') {
            if ($request->user()->id === $attempt->user_id && ! $attempt->isExpired()) {
                return redirect()->route('quizzes.take', [$quiz, $attempt]);
            }

            $attempt = $this->grading->finalize($attempt);
        }

        $answers = $attempt->answers()->with('question')->get()->keyBy('quiz_question_id');

        return view('quizzes.result', [
            'quiz' => $quiz->load('classRoom.course'),
            'attempt' => $attempt,
            'questions' => $quiz->questions()->get(),
            'answers' => $answers,
        ]);
    }

    public function results(Request $request, Quiz $quiz): View
    {
        $this->ensureManager($request->user(), $quiz);

        $attempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('status', 'submitted')
            ->with('student')
            ->orderByDesc('score')
            ->get();

        return view('quizzes.results', [
            'quiz' => $quiz->load('classRoom.course'),
            'attempts' => $attempts,
            'sections' => $this->reports->quizResults($quiz),
        ]);
    }

    public function exportResults(Request $request, Quiz $quiz, string $format): Response
    {
        $this->ensureManager($request->user(), $quiz);
        abort_unless(in_array($format, ['pdf', 'xlsx', 'csv'], true), 404);

        $sections = $this->reports->quizResults($quiz);
        $title = 'Hasil Quiz — '.$quiz->title;
        $filename = Str::slug('hasil-quiz-'.$quiz->title).'-'.now()->format('Y-m-d');

        return match ($format) {
            'pdf' => $this->exporter->pdf($title, $sections, $filename),
            'xlsx' => $this->exporter->xlsx($title, $sections, $filename),
            'csv' => $this->exporter->csv($title, $sections, $filename),
        };
    }

    private function ensureManager($user, Quiz $quiz): void
    {
        abort_unless(
            $user->isAdmin()
                || $quiz->created_by === $user->id
                || $quiz->classRoom?->lecturer_id === $user->id,
            403,
        );
    }

    private function ensureResultAccess(Request $request, Quiz $quiz, QuizAttempt $attempt): void
    {
        $user = $request->user();

        if ($user->isStudent()) {
            abort_unless($attempt->user_id === $user->id, 403);

            return;
        }

        $this->ensureManager($user, $quiz);
    }

    private function ensureAttemptBelongsToQuiz(QuizAttempt $attempt, Quiz $quiz): void
    {
        abort_unless($attempt->quiz_id === $quiz->id, 404);
    }
}
