<?php

namespace App\Services;

use App\Enums\MaterialStatus;
use App\Enums\SubmissionStatus;
use App\Models\Assignment;
use App\Models\ClassRoom;
use App\Models\DiscussionTopic;
use App\Models\LearningMaterial;
use App\Models\MaterialProgress;
use App\Models\PwaDevice;
use App\Models\PwaNotificationLog;
use App\Models\PwaOfflineDownload;
use App\Models\PwaSyncLog;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Reflection;
use App\Models\ResearchDataset;
use App\Models\ResearchIdea;
use App\Models\ResearchInnovation;
use App\Models\ResearchOpportunity;
use App\Models\ResearchProject;
use App\Models\ResearchProposal;
use App\Models\ResearchPublication;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Collection;

class ReportService
{
    /**
     * @return array<int, array{title: string, columns: array<int, string>, rows: array<int, array<int, mixed>>}>
     */
    public function academic(User $user, ?int $classId = null): array
    {
        $classes = ClassRoom::query()
            ->with('course')
            ->withCount(['students', 'materials', 'assignments'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('lecturer_id', $user->id))
            ->when($classId, fn ($q) => $q->whereKey($classId))
            ->orderBy('code')
            ->get();

        $classIds = $classes->pluck('id')->all();

        $submissions = Submission::query()
            ->whereHas('assignment', fn ($q) => $q->whereIn('class_id', $classIds))
            ->with(['assignment.classRoom.course', 'student'])
            ->get();
        $submissionsByClass = $submissions->groupBy(fn (Submission $submission) => $submission->assignment?->class_id);

        $topicsByClass = DiscussionTopic::whereIn('class_id', $classIds)
            ->selectRaw('class_id, COUNT(*) as total')
            ->groupBy('class_id')
            ->pluck('total', 'class_id');

        $reflectionsByClass = Reflection::whereIn('class_id', $classIds)
            ->selectRaw('class_id, COUNT(*) as total')
            ->groupBy('class_id')
            ->pluck('total', 'class_id');

        $graded = $submissions->where('status', SubmissionStatus::Graded);
        $average = $graded->count() > 0 ? round((float) $graded->avg('score'), 2) : 0;

        $summary = [
            ['Jumlah mata kuliah', $classes->pluck('course_id')->unique()->count()],
            ['Jumlah kelas', $classes->count()],
            ['Mahasiswa terdaftar', User::whereHas('enrolledClasses', fn ($q) => $q->whereIn('classes.id', $classIds))->count()],
            ['Materi terbit', LearningMaterial::whereIn('class_id', $classIds)->where('status', MaterialStatus::Published)->count()],
            ['Tugas', Assignment::whereIn('class_id', $classIds)->count()],
            ['Pengumpulan tugas', $submissions->whereNotNull('submitted_at')->count()],
            ['Tugas sudah dinilai', $graded->count()],
            ['Rata-rata nilai', number_format($average, 2, ',', '.')],
            ['Topik diskusi', (int) $topicsByClass->sum()],
            ['Refleksi', (int) $reflectionsByClass->sum()],
            ['Percobaan quiz selesai', QuizAttempt::whereHas('quiz', fn ($q) => $q->whereIn('class_id', $classIds))->where('status', 'submitted')->count()],
        ];

        $classRows = $classes->map(function (ClassRoom $class) use ($submissionsByClass, $topicsByClass, $reflectionsByClass) {
            $classSubmissions = $submissionsByClass->get($class->id, collect());
            $classGraded = $classSubmissions->where('status', SubmissionStatus::Graded);

            return [
                $class->course?->code,
                $class->course?->name,
                $class->name,
                $class->schedule,
                $class->students_count,
                $class->materials_count,
                $class->assignments_count,
                $classSubmissions->whereNotNull('submitted_at')->count(),
                $classGraded->count(),
                $classGraded->count() > 0 ? number_format((float) $classGraded->avg('score'), 2, ',', '.') : '—',
                (int) ($topicsByClass[$class->id] ?? 0),
                (int) ($reflectionsByClass[$class->id] ?? 0),
            ];
        })->all();

        $students = User::query()
            ->where('role', 'student')
            ->whereHas('enrolledClasses', fn ($q) => $q->whereIn('classes.id', $classIds))
            ->withCount([
                'enrolledClasses as accessible_classes_count' => fn ($q) => $q->whereIn('classes.id', $classIds),
                'submissions as submitted_count' => fn ($q) => $q->whereNotNull('submitted_at'),
                'submissions as graded_count' => fn ($q) => $q->where('status', SubmissionStatus::Graded),
                'materialProgress as completed_materials_count' => fn ($q) => $q->whereNotNull('completed_at'),
                'reflections as reflection_count',
                'quizAttempts as quiz_attempts_count' => fn ($q) => $q->where('status', 'submitted'),
            ])
            ->withAvg(['submissions as average_score' => fn ($q) => $q->where('status', SubmissionStatus::Graded)], 'score')
            ->orderBy('name')
            ->get();

        $studentRows = $students->map(fn (User $student) => [
            $student->name,
            $student->identifier,
            $student->accessible_classes_count,
            $student->completed_materials_count,
            $student->submitted_count,
            $student->graded_count,
            $student->average_score !== null ? number_format((float) $student->average_score, 2, ',', '.') : '—',
            $student->reflection_count,
            $student->quiz_attempts_count,
        ])->all();

        $assignmentRows = $submissions
            ->whereNotNull('submitted_at')
            ->sortByDesc('submitted_at')
            ->map(fn (Submission $submission) => [
                $submission->assignment?->classRoom?->course?->name,
                $submission->assignment?->title,
                $submission->student?->name,
                $submission->submitted_at?->format('d/m/Y H:i'),
                $submission->status->label(),
                $submission->score !== null ? number_format((float) $submission->score, 2, ',', '.') : '—',
                $submission->graded_at?->format('d/m/Y H:i'),
            ])->values()->all();

        $quizRows = QuizAttempt::query()
            ->whereHas('quiz', fn ($q) => $q->whereIn('class_id', $classIds))
            ->where('status', 'submitted')
            ->with(['student', 'quiz.classRoom.course'])
            ->latest('submitted_at')
            ->get()
            ->map(fn (QuizAttempt $attempt) => [
                $attempt->quiz?->classRoom?->course?->name,
                $attempt->quiz?->title,
                $attempt->student?->name,
                $attempt->attempt_number,
                $attempt->score !== null ? number_format((float) $attempt->score, 2, ',', '.') : '—',
                $attempt->max_score !== null ? number_format((float) $attempt->max_score, 2, ',', '.') : '—',
                $attempt->percentage().'%',
                $attempt->submitted_at?->format('d/m/Y H:i'),
            ])->all();

        return [
            [
                'title' => 'Ringkasan Akademik',
                'columns' => ['Metrik', 'Nilai'],
                'rows' => $summary,
            ],
            [
                'title' => 'Rekap per Kelas',
                'columns' => ['Kode MK', 'Mata Kuliah', 'Kelas', 'Jadwal', 'Mahasiswa', 'Materi', 'Tugas', 'Pengumpulan', 'Dinilai', 'Rata-rata', 'Diskusi', 'Refleksi'],
                'rows' => $classRows,
            ],
            [
                'title' => 'Rekap per Mahasiswa',
                'columns' => ['Mahasiswa', 'NIM', 'Kelas', 'Materi Selesai', 'Pengumpulan', 'Dinilai', 'Rata-rata', 'Refleksi', 'Quiz Selesai'],
                'rows' => $studentRows,
            ],
            [
                'title' => 'Nilai Tugas',
                'columns' => ['Mata Kuliah', 'Tugas', 'Mahasiswa', 'Dikumpulkan', 'Status', 'Nilai', 'Dinilai'],
                'rows' => $assignmentRows,
            ],
            [
                'title' => 'Hasil Quiz',
                'columns' => ['Mata Kuliah', 'Quiz', 'Mahasiswa', 'Percobaan', 'Nilai', 'Maksimal', 'Persentase', 'Dikumpulkan'],
                'rows' => $quizRows,
            ],
        ];
    }

    /**
     * @return array<int, array{title: string, columns: array<int, string>, rows: array<int, array<int, mixed>>}>
     */
    public function research(): array
    {
        $ideas = ResearchIdea::with('user')->latest()->get();
        $proposals = ResearchProposal::with('user')->latest()->get();
        $projects = ResearchProject::with('leader')->latest()->get();
        $datasets = ResearchDataset::with(['owner', 'project'])->latest()->get();
        $publications = ResearchPublication::with('user')->latest()->get();
        $innovations = ResearchInnovation::with('user')->latest()->get();
        $opportunities = ResearchOpportunity::latest()->get();

        return [
            [
                'title' => 'Ringkasan Riset & Inovasi',
                'columns' => ['Metrik', 'Nilai'],
                'rows' => [
                    ['Ide penelitian', ResearchIdea::count()],
                    ['Proposal penelitian', ResearchProposal::count()],
                    ['Proyek penelitian', ResearchProject::count()],
                    ['Dataset penelitian', ResearchDataset::count()],
                    ['Publikasi', ResearchPublication::count()],
                    ['Inovasi', ResearchInnovation::count()],
                    ['Peluang riset', ResearchOpportunity::count()],
                ],
            ],
            [
                'title' => 'Ide Penelitian',
                'columns' => ['Judul', 'Pemilik', 'Bidang', 'Status', 'Dibuat'],
                'rows' => $ideas->map(fn (ResearchIdea $idea) => [
                    $idea->title, $idea->user?->name, $idea->field, $idea->status->label(), $idea->created_at?->format('d/m/Y'),
                ])->all(),
            ],
            [
                'title' => 'Proposal Penelitian',
                'columns' => ['Judul', 'Pemilik', 'Status', 'Diajukan', 'Direview'],
                'rows' => $proposals->map(fn (ResearchProposal $proposal) => [
                    $proposal->title, $proposal->user?->name, ucfirst(str_replace('_', ' ', $proposal->status)),
                    $proposal->submitted_at?->format('d/m/Y'), $proposal->reviewed_at?->format('d/m/Y'),
                ])->all(),
            ],
            [
                'title' => 'Proyek Penelitian',
                'columns' => ['Kode', 'Judul', 'Ketua', 'Status', 'Progres', 'Mulai', 'Target'],
                'rows' => $projects->map(fn (ResearchProject $project) => [
                    $project->code, $project->title, $project->leader?->name,
                    ucfirst(str_replace('_', ' ', $project->status)), $project->progress.'%',
                    $project->start_date?->format('d/m/Y'), $project->end_date?->format('d/m/Y'),
                ])->all(),
            ],
            [
                'title' => 'Dataset Penelitian',
                'columns' => ['Judul', 'Pemilik', 'Proyek', 'Kategori', 'Akses', 'Lisensi', 'Tahun'],
                'rows' => $datasets->map(fn (ResearchDataset $dataset) => [
                    $dataset->title, $dataset->owner?->name, $dataset->project?->title,
                    $dataset->category, ucfirst($dataset->access_level), $dataset->license, $dataset->year,
                ])->all(),
            ],
            [
                'title' => 'Publikasi Ilmiah',
                'columns' => ['Judul', 'Jenis', 'Penulis', 'Status', 'Jurnal/Penerbit', 'DOI', 'Terbit'],
                'rows' => $publications->map(fn (ResearchPublication $publication) => [
                    $publication->title, ucfirst(str_replace('_', ' ', $publication->type)), $publication->user?->name,
                    ucfirst(str_replace('_', ' ', $publication->status)), $publication->journal, $publication->doi,
                    $publication->published_at?->format('d/m/Y'),
                ])->all(),
            ],
            [
                'title' => 'Inovasi & HKI',
                'columns' => ['Judul', 'Pengusul', 'Status', 'Potensi', 'Nomor HKI'],
                'rows' => $innovations->map(fn (ResearchInnovation $innovation) => [
                    $innovation->title, $innovation->user?->name, ucfirst($innovation->status),
                    $innovation->potential, $innovation->hki_number,
                ])->all(),
            ],
            [
                'title' => 'Peluang Riset',
                'columns' => ['Judul', 'Jenis', 'Penyelenggara', 'Deadline', 'Terverifikasi', 'Sumber'],
                'rows' => $opportunities->map(fn (ResearchOpportunity $opportunity) => [
                    $opportunity->title, ucfirst($opportunity->type), $opportunity->organizer,
                    $opportunity->deadline?->format('d/m/Y'), $opportunity->verified_at?->format('d/m/Y'),
                    $opportunity->source_url,
                ])->all(),
            ],
        ];
    }

    /**
     * @return array<int, array{title: string, columns: array<int, string>, rows: array<int, array<int, mixed>>}>
     */
    public function pwa(): array
    {
        $devices = PwaDevice::with('user')->latest()->get();
        $downloads = PwaOfflineDownload::with(['user', 'material'])->latest()->get();
        $syncLogs = PwaSyncLog::with('user')->latest()->get();
        $notifications = PwaNotificationLog::with('user')->latest()->get();

        return [
            [
                'title' => 'Ringkasan PWA',
                'columns' => ['Metrik', 'Nilai'],
                'rows' => [
                    ['Versi aplikasi', config('app.version', '2.1.0')],
                    ['Perangkat terdaftar', $devices->count()],
                    ['Perangkat aktif', $devices->where('is_active', true)->count()],
                    ['Perangkat dengan subscription', $devices->whereNotNull('push_subscription')->count()],
                    ['Materi offline tercatat', $downloads->count()],
                    ['Aktivitas sinkronisasi', $syncLogs->count()],
                    ['Sinkronisasi berhasil', $syncLogs->where('status', 'synced')->count()],
                    ['Sinkronisasi gagal', $syncLogs->where('status', 'failed')->count()],
                    ['Konflik sinkronisasi', $syncLogs->where('status', 'conflict')->count()],
                    ['Notifikasi tercatat', $notifications->count()],
                    ['Notifikasi terkirim', $notifications->where('status', 'sent')->count()],
                ],
            ],
            [
                'title' => 'Perangkat Terdaftar',
                'columns' => ['Pengguna', 'Perangkat', 'Browser', 'Platform', 'Aktif', 'Subscription', 'Terakhir Terlihat'],
                'rows' => $devices->map(fn (PwaDevice $device) => [
                    $device->user?->name, $device->name, $device->browser, $device->platform,
                    $device->is_active ? 'Aktif' : 'Dicabut',
                    $device->push_subscription ? 'Tersedia' : 'Belum ada',
                    $device->last_seen_at?->format('d/m/Y H:i'),
                ])->all(),
            ],
            [
                'title' => 'Materi Offline',
                'columns' => ['Pengguna', 'Materi', 'Diunduh'],
                'rows' => $downloads->map(fn (PwaOfflineDownload $download) => [
                    $download->user?->name, $download->material?->title, $download->downloaded_at?->format('d/m/Y H:i'),
                ])->all(),
            ],
            [
                'title' => 'Log Sinkronisasi',
                'columns' => ['Pengguna', 'Entitas', 'Aksi', 'Status', 'Pesan', 'Waktu'],
                'rows' => $syncLogs->map(fn (PwaSyncLog $log) => [
                    $log->user?->name, $log->entity_type, $log->action, $log->status, $log->message, $log->created_at?->format('d/m/Y H:i'),
                ])->all(),
            ],
            [
                'title' => 'Log Notifikasi',
                'columns' => ['Pengguna', 'Judul', 'Status', 'Terkirim'],
                'rows' => $notifications->map(fn (PwaNotificationLog $notification) => [
                    $notification->user?->name, $notification->title, $notification->status, $notification->sent_at?->format('d/m/Y H:i'),
                ])->all(),
            ],
        ];
    }

    /**
     * @return array<int, array{title: string, columns: array<int, string>, rows: array<int, array<int, mixed>>}>
     */
    public function quizResults(Quiz $quiz): array
    {
        $attempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('status', 'submitted')
            ->with('student')
            ->orderByDesc('score')
            ->get();

        $average = $attempts->count() > 0 ? round((float) $attempts->avg('score'), 2) : 0;
        $highest = $attempts->count() > 0 ? (float) $attempts->max('score') : 0;
        $lowest = $attempts->count() > 0 ? (float) $attempts->min('score') : 0;

        $perStudent = $attempts->groupBy('user_id')->map(function (Collection $rows) {
            $best = $rows->sortByDesc('score')->first();
            $latest = $rows->sortByDesc('submitted_at')->first();

            return [
                $best->student?->name,
                $best->student?->identifier,
                $rows->count(),
                number_format((float) $best->score, 2, ',', '.'),
                number_format((float) $latest->score, 2, ',', '.'),
                $latest->submitted_at?->format('d/m/Y H:i'),
            ];
        })->values()->all();

        return [
            [
                'title' => 'Ringkasan Quiz',
                'columns' => ['Metrik', 'Nilai'],
                'rows' => [
                    ['Judul quiz', $quiz->title],
                    ['Kelas', $quiz->classRoom?->course?->name.' — '.$quiz->classRoom?->name],
                    ['Jumlah soal', $quiz->questions()->count()],
                    ['Percobaan selesai', $attempts->count()],
                    ['Mahasiswa mengerjakan', $attempts->pluck('user_id')->unique()->count()],
                    ['Rata-rata nilai', number_format($average, 2, ',', '.')],
                    ['Nilai tertinggi', number_format($highest, 2, ',', '.')],
                    ['Nilai terendah', number_format($lowest, 2, ',', '.')],
                ],
            ],
            [
                'title' => 'Rekap per Mahasiswa',
                'columns' => ['Mahasiswa', 'NIM', 'Percobaan', 'Nilai Terbaik', 'Nilai Terakhir', 'Terakhir Dikerjakan'],
                'rows' => $perStudent,
            ],
            [
                'title' => 'Semua Percobaan',
                'columns' => ['Mahasiswa', 'NIM', 'Percobaan', 'Nilai', 'Maksimal', 'Persentase', 'Dikumpulkan'],
                'rows' => $attempts->map(fn (QuizAttempt $attempt) => [
                    $attempt->student?->name,
                    $attempt->student?->identifier,
                    $attempt->attempt_number,
                    number_format((float) $attempt->score, 2, ',', '.'),
                    number_format((float) $attempt->max_score, 2, ',', '.'),
                    $attempt->percentage().'%',
                    $attempt->submitted_at?->format('d/m/Y H:i'),
                ])->all(),
            ],
        ];
    }
}
