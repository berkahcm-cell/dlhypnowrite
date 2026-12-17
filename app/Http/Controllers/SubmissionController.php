<?php

namespace App\Http\Controllers;

use App\Enums\SubmissionStatus;
use App\Models\ActivityLog;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\SubmissionVersion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function store(Request $request, Assignment $assignment): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isStudent() && $user->isEnrolledIn($assignment->classRoom), 403);

        abort_if(! $assignment->is_published, 404);

        if ($assignment->isOverdue() && ! $assignment->allow_late) {
            return back()->withErrors(['content' => 'Batas waktu pengumpulan telah berakhir.'])->withInput();
        }

        $validated = $request->validate([
            'content' => ['required', 'string', 'min:20', 'max:50000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,txt,zip', 'max:10240'],
        ]);

        $submission = Submission::firstOrNew([
            'assignment_id' => $assignment->id,
            'user_id' => $user->id,
        ]);

        if ($request->hasFile('attachment')) {
            if ($submission->attachment_path) {
                Storage::disk('local')->delete($submission->attachment_path);
            }
            $validated['attachment_path'] = $request->file('attachment')->store('submissions/'.$user->id, 'local');
        }

        $isRevision = $submission->exists && in_array($submission->status, [
            SubmissionStatus::RevisionRequested,
            SubmissionStatus::Reviewed,
            SubmissionStatus::Graded,
        ], true);

        $submission->fill([
            'content' => $validated['content'],
            'attachment_path' => $validated['attachment_path'] ?? $submission->attachment_path,
            'status' => $isRevision ? SubmissionStatus::Resubmitted : SubmissionStatus::Submitted,
            'submitted_at' => now(),
        ]);
        $submission->save();

        $version = (int) $submission->versions()->max('version') + 1;
        SubmissionVersion::create([
            'submission_id' => $submission->id,
            'version' => $version,
            'content' => $submission->content,
            'attachment_path' => $submission->attachment_path,
            'created_by' => $user->id,
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'event' => 'submission.submitted',
            'subject_type' => Submission::class,
            'subject_id' => $submission->id,
            'description' => 'Mengumpulkan tugas: '.$assignment->title,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('assignments.show', $assignment)
            ->with('status', 'Tugas berhasil dikumpulkan. Versi '.$version.' tersimpan.');
    }

    public function grade(Request $request, Submission $submission): RedirectResponse
    {
        $user = $request->user();
        $assignment = $submission->assignment;

        abort_unless($user->isAdmin() || $assignment->created_by === $user->id || $assignment->classRoom->lecturer_id === $user->id, 403);

        $assignment->loadMissing('rubric.criteria');
        $rubric = $assignment->rubric;
        $rubricReady = $rubric !== null
            && $rubric->criteria->isNotEmpty()
            && (int) $rubric->criteria->sum('weight') === 100;

        $rules = [
            'feedback' => ['required', 'string', 'max:5000'],
            'request_revision' => ['nullable', 'boolean'],
        ];

        if ($rubricReady) {
            $rules['criteria_scores'] = ['required', 'array'];

            foreach ($rubric->criteria as $criterion) {
                $rules['criteria_scores.'.$criterion->id] = ['required', 'numeric', 'min:0', 'max:100'];
            }
        } else {
            $rules['score'] = ['required', 'numeric', 'min:0', 'max:'.$assignment->max_score];
        }

        $validated = $request->validate($rules, [
            'criteria_scores.required' => 'Rubrik belum lengkap atau skor kriteria belum diisi.',
            'criteria_scores.*.required' => 'Semua kriteria rubrik wajib diberi skor.',
            'criteria_scores.*.numeric' => 'Skor kriteria harus berupa angka.',
            'criteria_scores.*.min' => 'Skor kriteria minimal 0.',
            'criteria_scores.*.max' => 'Skor kriteria maksimal 100.',
        ]);

        if ($rubricReady) {
            $weighted = 0.0;

            foreach ($rubric->criteria as $criterion) {
                $weighted += (float) $validated['criteria_scores'][$criterion->id] * ((int) $criterion->weight / 100);
            }

            $score = round($weighted * ((float) $assignment->max_score / 100), 2);
        } else {
            $score = (float) $validated['score'];
        }

        $status = $request->boolean('request_revision')
            ? SubmissionStatus::RevisionRequested
            : SubmissionStatus::Graded;

        DB::transaction(function () use ($submission, $validated, $status, $user, $score, $rubric, $rubricReady) {
            $submission->update([
                'score' => $score,
                'feedback' => $validated['feedback'],
                'status' => $status,
                'graded_at' => now(),
                'graded_by' => $user->id,
            ]);

            $submission->assessmentDetails()->delete();

            if ($rubricReady && $rubric !== null) {
                foreach ($rubric->criteria as $criterion) {
                    $submission->assessmentDetails()->create([
                        'rubric_criterion_id' => $criterion->id,
                        'score' => $validated['criteria_scores'][$criterion->id],
                    ]);
                }
            }
        });

        ActivityLog::create([
            'user_id' => $user->id,
            'event' => 'submission.graded',
            'subject_type' => Submission::class,
            'subject_id' => $submission->id,
            'description' => 'Menilai tugas: '.$assignment->title,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('assignments.show', $assignment)
            ->with('status', 'Penilaian dan umpan balik berhasil disimpan.');
    }
}
