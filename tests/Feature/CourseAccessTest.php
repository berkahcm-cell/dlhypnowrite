<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_enrolled_student_can_view_course(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $course = Course::where('code', 'PBI-301')->firstOrFail();

        $this->actingAs($student)
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Menemukan Ide dalam Keheningan');
    }

    public function test_student_without_enrollment_cannot_view_course(): void
    {
        $outsider = User::factory()->create(['role' => 'student']);
        $course = Course::where('code', 'PBI-301')->firstOrFail();

        $this->actingAs($outsider)
            ->get(route('courses.show', $course))
            ->assertForbidden();
    }

    public function test_student_cannot_view_a_private_draft_material(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $course = Course::where('code', 'PBI-301')->firstOrFail();
        $class = $course->classes()->firstOrFail();

        $material = \App\Models\LearningMaterial::create([
            'class_id' => $class->id,
            'created_by' => $course->lecturer_id,
            'title' => 'Draft Rahasia',
            'slug' => 'draft-rahasia',
            'type' => 'text',
            'content' => 'Belum boleh dibaca.',
            'status' => 'draft',
        ]);

        $this->actingAs($student)
            ->get(route('materials.show', $material))
            ->assertNotFound();
    }
}
