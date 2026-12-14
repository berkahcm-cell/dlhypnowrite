<?php

namespace App\Http\Controllers;

use App\Enums\MaterialStatus;
use App\Models\Assignment;
use App\Models\ClassRoom;
use App\Models\LearningMaterial;
use App\Models\PwaDevice;
use App\Models\ResearchIdea;
use App\Models\ResearchProject;
use App\Models\ResearchPublication;
use App\Models\Submission;
use App\Models\User;
use App\Services\ReportExporter;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public const TYPES = [
        'academic' => 'Laporan Akademik',
        'research' => 'Laporan Penelitian & Inovasi',
        'pwa' => 'Laporan PWA',
    ];

    public function __construct(
        private readonly ReportService $reportService,
        private readonly ReportExporter $exporter,
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $classIds = ClassRoom::when(! $user->isAdmin(), fn ($q) => $q->where('lecturer_id', $user->id))
            ->pluck('id');

        return view('reports.index', [
            'stats' => [
                ['label' => 'Kelas', 'value' => $classIds->count(), 'icon' => 'easel', 'tone' => 'purple'],
                ['label' => 'Mahasiswa', 'value' => User::whereHas('enrolledClasses', fn ($q) => $q->whereIn('classes.id', $classIds))->count(), 'icon' => 'people', 'tone' => 'violet'],
                ['label' => 'Materi Terbit', 'value' => LearningMaterial::whereIn('class_id', $classIds)->where('status', MaterialStatus::Published)->count(), 'icon' => 'book', 'tone' => 'gold'],
                ['label' => 'Tugas Dinilai', 'value' => Submission::whereHas('assignment', fn ($q) => $q->whereIn('class_id', $classIds))->where('status', 'graded')->count(), 'icon' => 'clipboard-check', 'tone' => 'emerald'],
                ['label' => 'Ide Penelitian', 'value' => ResearchIdea::count(), 'icon' => 'lightbulb', 'tone' => 'purple'],
                ['label' => 'Proyek Penelitian', 'value' => ResearchProject::count(), 'icon' => 'diagram-3', 'tone' => 'violet'],
                ['label' => 'Publikasi', 'value' => ResearchPublication::count(), 'icon' => 'file-earmark-text', 'tone' => 'gold'],
                ['label' => 'Perangkat PWA', 'value' => PwaDevice::count(), 'icon' => 'phone', 'tone' => 'emerald'],
            ],
            'types' => self::TYPES,
        ]);
    }

    public function academic(Request $request): View
    {
        $user = $request->user();
        $classId = $request->integer('class_id') ?: null;

        $classes = ClassRoom::with('course')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('lecturer_id', $user->id))
            ->orderBy('code')
            ->get();

        if ($classId && ! $classes->contains('id', $classId)) {
            $classId = null;
        }

        return view('reports.show', [
            'active' => 'academic',
            'title' => self::TYPES['academic'],
            'description' => 'Rekap mahasiswa, kelas, materi, tugas, nilai, diskusi, refleksi, dan quiz.',
            'sections' => $this->reportService->academic($user, $classId),
            'classes' => $classes,
            'classId' => $classId,
            'types' => self::TYPES,
        ]);
    }

    public function research(Request $request): View
    {
        return view('reports.show', [
            'active' => 'research',
            'title' => self::TYPES['research'],
            'description' => 'Rekap ide, proposal, proyek, dataset, publikasi, inovasi, dan peluang riset.',
            'sections' => $this->reportService->research(),
            'classes' => collect(),
            'classId' => null,
            'types' => self::TYPES,
        ]);
    }

    public function pwa(Request $request): View
    {
        return view('reports.show', [
            'active' => 'pwa',
            'title' => self::TYPES['pwa'],
            'description' => 'Perangkat terdaftar, sinkronisasi, materi offline, dan log notifikasi.',
            'sections' => $this->reportService->pwa(),
            'classes' => collect(),
            'classId' => null,
            'types' => self::TYPES,
        ]);
    }

    public function export(Request $request, string $type, string $format): Response
    {
        abort_unless(array_key_exists($type, self::TYPES), 404);
        abort_unless(in_array($format, ['pdf', 'xlsx', 'csv'], true), 404);

        $user = $request->user();

        $sections = match ($type) {
            'academic' => $this->reportService->academic(
                $user,
                $request->integer('class_id') ?: null,
            ),
            'research' => $this->reportService->research(),
            'pwa' => $this->reportService->pwa(),
        };

        $filename = Str::slug(self::TYPES[$type]).'-'.now()->format('Y-m-d');

        return match ($format) {
            'pdf' => $this->exporter->pdf(self::TYPES[$type], $sections, $filename),
            'xlsx' => $this->exporter->xlsx(self::TYPES[$type], $sections, $filename),
            'csv' => $this->exporter->csv(self::TYPES[$type], $sections, $filename),
        };
    }
}
