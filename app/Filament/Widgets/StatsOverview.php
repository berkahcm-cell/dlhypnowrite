<?php

namespace App\Filament\Widgets;

use App\Enums\SubmissionStatus;
use App\Models\ClassRoom;
use App\Models\Course;
use App\Models\ResearchProject;
use App\Models\Submission;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Ringkasan platform';

    protected function getStats(): array
    {
        $pending = Submission::where('status', '!=', SubmissionStatus::Graded)
            ->whereNotNull('submitted_at')
            ->count();

        return [
            Stat::make('Mahasiswa', User::where('role', 'student')->count())
                ->description('Akun mahasiswa aktif terdaftar')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),
            Stat::make('Mata kuliah', Course::count())
                ->description(ClassRoom::count().' kelas berjalan')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('info'),
            Stat::make('Perlu dinilai', $pending)
                ->description($pending > 0 ? 'Tugas menunggu umpan balik' : 'Semua tugas telah dinilai')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color($pending > 0 ? 'warning' : 'success'),
            Stat::make('Proyek penelitian', ResearchProject::count())
                ->description('Proyek aktif dan terarsip')
                ->descriptionIcon('heroicon-m-beaker')
                ->color('success'),
        ];
    }
}
