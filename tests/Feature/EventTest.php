<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use App\Notifications\EventRegisteredNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_agenda_lists_upcoming_and_past_events_but_hides_drafts(): void
    {
        $lecturer = $this->lecturer();
        $draft = $this->makeEvent(['status' => 'draft', 'title' => 'Agenda Draft Rahasia']);

        $this->get(route('events.index'))
            ->assertOk()
            ->assertSee('Workshop Menulis Kreatif Berbantuan AI')
            ->assertSee('Seminar Literasi Digital & Kecerdasan Artifisial')
            ->assertDontSee('Agenda Draft Rahasia');

        $this->get(route('events.show', 'workshop-menulis-kreatif-berbantuan-ai'))
            ->assertOk()
            ->assertSee('Workshop Menulis Kreatif Berbantuan AI');

        $this->get(route('events.show', $draft->slug))->assertNotFound();
    }

    public function test_student_can_register_and_receives_ticket_and_notification(): void
    {
        $student = $this->student('alya');
        $event = $this->workshop();

        $this->actingAs($student)
            ->post(route('events.register', $event->slug))
            ->assertRedirect(route('events.show', $event->slug));

        $registration = EventRegistration::where('event_id', $event->id)
            ->where('user_id', $student->id)
            ->firstOrFail();

        $this->assertSame('registered', $registration->status);
        $this->assertNotEmpty($registration->registration_code);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $student->id,
            'type' => EventRegisteredNotification::class,
        ]);

        $this->actingAs($student)
            ->get(route('events.show', $event->slug))
            ->assertOk()
            ->assertSee($registration->registration_code)
            ->assertSee('https://meet.example.com/dlhypnowrite-workshop');

        $this->actingAs($student)
            ->get(route('events.mine'))
            ->assertOk()
            ->assertSee($registration->registration_code)
            ->assertSee('Workshop Menulis Kreatif Berbantuan AI');
    }

    public function test_guest_cannot_register_and_meeting_link_is_hidden_before_registration(): void
    {
        $student = $this->student('alya');
        $event = $this->workshop();

        $this->post(route('events.register', $event->slug))->assertRedirect(route('login'));
        $this->assertDatabaseMissing('event_registrations', ['event_id' => $event->id, 'user_id' => $student->id]);

        $this->get(route('events.show', $event->slug))
            ->assertOk()
            ->assertDontSee('https://meet.example.com/dlhypnowrite-workshop');

        $this->actingAs($student)
            ->get(route('events.show', $event->slug))
            ->assertOk()
            ->assertDontSee('https://meet.example.com/dlhypnowrite-workshop');
    }

    public function test_registration_is_rejected_when_deadline_passed_or_capacity_is_full(): void
    {
        $student = $this->student('alya');
        $event = $this->workshop();

        $event->update(['registration_deadline' => now()->subMinute()]);

        $this->actingAs($student)
            ->from(route('events.show', $event->slug))
            ->post(route('events.register', $event->slug))
            ->assertRedirect(route('events.show', $event->slug))
            ->assertSessionHasErrors('event');

        // Bagas sudah terdaftar dari seeder; kapasitas 1 membuat kuota penuh.
        $event->update([
            'registration_deadline' => now()->addDay(),
            'capacity' => 1,
        ]);

        $this->actingAs($student)
            ->from(route('events.show', $event->slug))
            ->post(route('events.register', $event->slug))
            ->assertSessionHasErrors('event');

        $this->assertDatabaseMissing('event_registrations', [
            'event_id' => $event->id,
            'user_id' => $student->id,
        ]);
    }

    public function test_duplicate_registration_is_rejected_but_cancelled_registration_can_be_renewed(): void
    {
        $student = $this->student('alya');
        $event = $this->workshop();

        $this->actingAs($student)->post(route('events.register', $event->slug));
        $this->actingAs($student)
            ->from(route('events.show', $event->slug))
            ->post(route('events.register', $event->slug))
            ->assertSessionHasErrors('event');
        $this->assertSame(1, EventRegistration::where('event_id', $event->id)->where('user_id', $student->id)->count());

        $this->actingAs($student)->delete(route('events.cancel', $event->slug));
        $this->assertSame('cancelled', EventRegistration::where('event_id', $event->id)->where('user_id', $student->id)->firstOrFail()->status);

        $this->actingAs($student)->post(route('events.register', $event->slug));
        $this->assertSame('registered', EventRegistration::where('event_id', $event->id)->where('user_id', $student->id)->firstOrFail()->status);
        $this->assertSame(1, EventRegistration::where('event_id', $event->id)->where('user_id', $student->id)->count());
    }

    public function test_lecturer_can_preview_draft_event_but_student_cannot(): void
    {
        $lecturer = $this->lecturer();
        $student = $this->student('alya');
        $draft = $this->makeEvent(['status' => 'draft', 'title' => 'Agenda Draft untuk Pratinjau']);

        $this->actingAs($student)->get(route('events.show', $draft->slug))->assertNotFound();
        $this->actingAs($lecturer)
            ->get(route('events.show', $draft->slug))
            ->assertOk()
            ->assertSee('Pratinjau draft');
    }

    public function test_lecturer_can_manage_events_and_registrations_in_admin_but_student_cannot(): void
    {
        $lecturer = $this->lecturer();
        $student = $this->student('alya');

        $this->actingAs($lecturer)->get('/admin/events')->assertOk()->assertSee('Workshop Menulis Kreatif Berbantuan AI');
        $this->actingAs($lecturer)->get('/admin/event-registrations')->assertOk()->assertSee('Bagas Pratama');
        $this->actingAs($lecturer)->get('/admin/events/create')->assertOk();
        $this->actingAs($lecturer)->get('/admin/events/'.$this->workshop()->id.'/edit')->assertOk();
        $this->actingAs($lecturer)->get('/admin/event-registrations/create')->assertOk();

        $this->actingAs($student)->get('/admin/events')->assertForbidden();
        $this->actingAs($student)->get('/admin/event-registrations')->assertForbidden();
    }

    public function test_event_poster_is_served_for_public_event(): void
    {
        Storage::fake('public');
        $event = $this->workshop();

        Storage::disk('public')->put(
            'events/poster-uji.jpg',
            UploadedFile::fake()->image('poster-uji.jpg', 600, 400)->getContent(),
        );
        $event->update(['poster_path' => 'events/poster-uji.jpg']);

        $this->get(route('events.poster', $event->slug))->assertOk();
    }

    private function workshop(): Event
    {
        return Event::where('slug', 'workshop-menulis-kreatif-berbantuan-ai')->firstOrFail();
    }

    private function lecturer(): User
    {
        return User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();
    }

    private function student(string $name): User
    {
        return User::where('email', $name.'@dlhypnowrite.test')->firstOrFail();
    }

    private function makeEvent(array $overrides = []): Event
    {
        $lecturer = $this->lecturer();

        return Event::create(array_merge([
            'type' => 'seminar',
            'title' => 'Agenda Uji',
            'slug' => 'agenda-uji-'.uniqid(),
            'description' => 'Deskripsi agenda uji.',
            'speaker' => 'Narasumber Uji',
            'mode' => 'offline',
            'location' => 'Ruang Uji',
            'starts_at' => now()->addDays(3),
            'ends_at' => now()->addDays(3)->addHours(2),
            'registration_deadline' => now()->addDays(2),
            'capacity' => 20,
            'status' => 'published',
            'created_by' => $lecturer->id,
        ], $overrides));
    }
}
