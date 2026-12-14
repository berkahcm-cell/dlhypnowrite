<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\ClassRoom;
use App\Models\Submission;
use App\Models\User;
use App\Notifications\AssignmentPublishedNotification;
use App\Notifications\DeadlineReminderNotification;
use App\Notifications\SubmissionGradedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_publishing_assignment_notifies_enrolled_students(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $class = ClassRoom::where('code', 'MK-A')->firstOrFail();
        $before = $student->notifications()->count();

        $assignment = Assignment::create([
            'class_id' => $class->id,
            'created_by' => $class->lecturer_id,
            'title' => 'Tugas Baru untuk Notifikasi',
            'instructions' => 'Tulis paragraf pembuka.',
            'type' => 'essay',
            'due_at' => now()->addDays(3),
            'max_score' => 100,
            'allow_late' => false,
            'is_published' => false,
        ]);

        $assignment->update(['is_published' => true]);

        $this->assertSame($before + 1, $student->notifications()->count());
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $student->id,
            'type' => AssignmentPublishedNotification::class,
        ]);
    }

    public function test_grading_submission_notifies_the_student(): void
    {
        $lecturer = User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $submission = Submission::where('user_id', $student->id)->whereNotNull('submitted_at')->firstOrFail();
        $before = $student->notifications()->where('type', SubmissionGradedNotification::class)->count();

        $this->actingAs($lecturer)
            ->post(route('submissions.grade', $submission), [
                'score' => 91,
                'feedback' => 'Struktur sudah kuat; pertajam bagian refleksi.',
            ])
            ->assertRedirect();

        $this->assertSame(
            $before + 1,
            $student->notifications()->where('type', SubmissionGradedNotification::class)->count(),
        );
    }

    public function test_student_can_mark_one_and_all_notifications_as_read(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $notification = $student->unreadNotifications()->firstOrFail();

        $this->actingAs($student)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect($notification->data['url']);

        $this->assertNotNull($notification->fresh()->read_at);

        $this->actingAs($student)
            ->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, $student->unreadNotifications()->count());
    }

    public function test_student_cannot_mark_another_users_notification_as_read(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $other = User::where('email', 'bagas@dlhypnowrite.test')->firstOrFail();
        $notification = $other->unreadNotifications()->firstOrFail();

        $this->actingAs($student)
            ->post(route('notifications.read', $notification->id))
            ->assertNotFound();
    }

    public function test_notification_preferences_can_disable_category_and_email(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($student)
            ->put(route('notifications.preferences.update'), [
                'categories' => ['materials', 'assignments'],
                'email' => 1,
            ])
            ->assertRedirect();

        $student->refresh();
        $this->assertTrue($student->wantsNotification('assignments'));
        $this->assertFalse($student->wantsNotification('quiz'));
        $this->assertTrue($student->wantsEmailNotifications());

        $this->actingAs($student)
            ->put(route('notifications.preferences.update'), [
                'categories' => ['materials', 'assignments'],
            ])
            ->assertRedirect();

        $student->refresh();

        $class = ClassRoom::where('code', 'MK-A')->firstOrFail();
        $assignment = Assignment::create([
            'class_id' => $class->id,
            'created_by' => $class->lecturer_id,
            'title' => 'Tugas untuk Menguji Preferensi',
            'instructions' => 'Isi tugas.',
            'type' => 'essay',
            'due_at' => now()->addDays(4),
            'max_score' => 100,
            'is_published' => true,
        ]);

        $notification = new AssignmentPublishedNotification($assignment);
        $student->update([
            'notification_preferences' => [
                'categories' => ['assignments' => true],
                'email' => false,
            ],
        ]);

        $this->assertSame(['database'], $notification->via($student));

        $student->update([
            'notification_preferences' => [
                'categories' => ['assignments' => true],
                'email' => true,
            ],
        ]);

        $this->assertContains('mail', $notification->via($student));
    }

    public function test_disabled_category_does_not_create_new_notification(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $student->update([
            'notification_preferences' => [
                'categories' => ['assignments' => false],
                'email' => false,
            ],
        ]);
        $before = $student->notifications()->count();
        $class = ClassRoom::where('code', 'MK-A')->firstOrFail();

        Assignment::create([
            'class_id' => $class->id,
            'created_by' => $class->lecturer_id,
            'title' => 'Tugas Tanpa Notifikasi',
            'instructions' => 'Isi tugas.',
            'type' => 'essay',
            'due_at' => now()->addDays(4),
            'max_score' => 100,
            'is_published' => true,
        ]);

        $this->assertSame($before, $student->notifications()->count());
    }

    public function test_deadline_reminder_command_notifies_only_students_without_submission(): void
    {
        $class = ClassRoom::where('code', 'MK-A')->firstOrFail();
        $alya = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $bagas = User::where('email', 'bagas@dlhypnowrite.test')->firstOrFail();

        $assignment = Assignment::create([
            'class_id' => $class->id,
            'created_by' => $class->lecturer_id,
            'title' => 'Tugas dengan Tenggat Dekat',
            'instructions' => 'Segera kumpulkan.',
            'type' => 'essay',
            'due_at' => now()->addHours(12),
            'max_score' => 100,
            'is_published' => true,
        ]);

        Submission::create([
            'assignment_id' => $assignment->id,
            'user_id' => $alya->id,
            'status' => 'submitted',
            'content' => 'Sudah dikumpulkan sebelum pengingat.',
            'submitted_at' => now(),
        ]);

        $this->artisan('notifications:send-deadline-reminders')->assertSuccessful();

        $this->assertSame(
            0,
            $alya->notifications()->where('type', DeadlineReminderNotification::class)->count(),
        );
        $this->assertSame(
            1,
            $bagas->notifications()->where('type', DeadlineReminderNotification::class)->count(),
        );
    }

    public function test_notification_center_and_preferences_pages_load(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($student)->get(route('notifications.index'))->assertOk()->assertSee('Notifikasi');
        $this->actingAs($student)->get(route('notifications.preferences'))->assertOk()->assertSee('Preferensi notifikasi');
    }
}
