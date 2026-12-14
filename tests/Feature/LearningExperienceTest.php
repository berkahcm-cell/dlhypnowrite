<?php

namespace Tests\Feature;

use App\Models\ClassRoom;
use App\Models\DiscussionPost;
use App\Models\DiscussionTopic;
use App\Models\HypnoContent;
use App\Models\Reflection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearningExperienceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_hypno_page_lists_audio_and_records_history(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $content = HypnoContent::firstOrFail();

        $this->actingAs($student)
            ->get(route('hypno.index'))
            ->assertOk()
            ->assertSee('Napas untuk Memulai');

        $this->actingAs($student)
            ->postJson(route('hypno.record', $content), ['played_seconds' => 12])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('audio_histories', [
            'user_id' => $student->id,
            'hypno_content_id' => $content->id,
            'played_seconds' => 12,
        ]);
    }

    public function test_student_can_create_discussion_topic_in_enrolled_class(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $class = ClassRoom::where('code', 'MK-A')->firstOrFail();

        $this->actingAs($student)
            ->post(route('discussions.store'), [
                'class_id' => $class->id,
                'title' => 'Apakah detail selalu harus konkret?',
                'body' => 'Saya ingin mendengar pendapat teman-teman tentang penggunaan detail abstrak.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('discussion_topics', [
            'class_id' => $class->id,
            'user_id' => $student->id,
            'title' => 'Apakah detail selalu harus konkret?',
        ]);
    }

    public function test_reply_cannot_attach_to_post_from_another_topic(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $class = ClassRoom::where('code', 'MK-A')->firstOrFail();
        $topic = DiscussionTopic::where('class_id', $class->id)->firstOrFail();
        $otherTopic = DiscussionTopic::create([
            'class_id' => $class->id,
            'user_id' => $student->id,
            'title' => 'Topik lain',
            'body' => 'Isi topik lain untuk menguji validasi balasan.',
        ]);
        $otherPost = DiscussionPost::create([
            'discussion_topic_id' => $otherTopic->id,
            'user_id' => $student->id,
            'body' => 'Komentar pada topik lain.',
        ]);

        $this->actingAs($student)
            ->post(route('discussions.reply', $topic), [
                'body' => 'Balasan lintas topik.',
                'parent_id' => $otherPost->id,
            ])
            ->assertStatus(422);
    }

    public function test_student_only_sees_own_reflections(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $other = User::where('email', 'bagas@dlhypnowrite.test')->firstOrFail();

        Reflection::create([
            'user_id' => $other->id,
            'body' => 'Catatan privat milik Bagas yang tidak boleh terlihat oleh Alya.',
        ]);

        $this->actingAs($student)
            ->get(route('reflections.index'))
            ->assertOk()
            ->assertSee('Mendengarkan audio fokus selama sepuluh menit')
            ->assertDontSee('Catatan privat milik Bagas');
    }
}
