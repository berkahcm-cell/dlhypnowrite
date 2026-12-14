<?php

namespace App\Console\Commands;

use App\Models\Assignment;
use App\Models\Submission;
use App\Notifications\DeadlineReminderNotification;
use Illuminate\Console\Command;

class SendDeadlineReminders extends Command
{
    protected $signature = 'notifications:send-deadline-reminders {--hours=24 : Jendela waktu pengingat dalam jam}';

    protected $description = 'Kirim pengingat tenggat tugas kepada mahasiswa yang belum mengumpulkan';

    public function handle(): int
    {
        $hours = max(1, (int) $this->option('hours'));
        $sent = 0;

        $assignments = Assignment::query()
            ->where('is_published', true)
            ->whereBetween('due_at', [now(), now()->addHours($hours)])
            ->with(['classRoom.students', 'classRoom.course'])
            ->get();

        foreach ($assignments as $assignment) {
            $students = $assignment->classRoom?->students()
                ->wherePivot('status', 'active')
                ->get() ?? collect();

            foreach ($students as $student) {
                $alreadySubmitted = Submission::where('assignment_id', $assignment->id)
                    ->where('user_id', $student->id)
                    ->whereNotNull('submitted_at')
                    ->exists();

                if ($alreadySubmitted) {
                    continue;
                }

                $student->notify(new DeadlineReminderNotification($assignment));
                $sent++;
            }
        }

        $this->info("Pengingat tenggat terkirim: {$sent}");

        return self::SUCCESS;
    }
}
