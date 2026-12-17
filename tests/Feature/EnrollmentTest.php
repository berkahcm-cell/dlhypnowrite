<?php

namespace Tests\Feature;

use App\Models\ClassRoom;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class EnrollmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_lecturer_can_manage_class_students_and_students_cannot(): void
    {
        $lecturer = $this->lecturer();
        $student = $this->student('alya');
        $class = $this->classRoom();

        $this->actingAs($lecturer)->get(route('classes.students.index', $class))
            ->assertOk()
            ->assertSee('Alya Putri');

        $this->actingAs($student)->get(route('classes.students.index', $class))->assertForbidden();
    }

    public function test_lecturer_can_add_student_by_nim_and_remove_them(): void
    {
        $lecturer = $this->lecturer();
        $class = $this->classRoom();
        $student = User::factory()->create([
            'name' => 'Dewi Baru',
            'email' => 'dewi.baru@dlhypnowrite.test',
            'identifier' => '2026999',
            'role' => 'student',
        ]);

        $this->actingAs($lecturer)
            ->post(route('classes.students.store', $class), ['identifier' => '2026999'])
            ->assertRedirect();

        $enrollment = Enrollment::where('class_id', $class->id)->where('user_id', $student->id)->firstOrFail();

        $this->actingAs($lecturer)
            ->post(route('classes.students.store', $class), ['identifier' => $student->email])
            ->assertSessionHasErrors('identifier');

        $this->actingAs($lecturer)
            ->delete(route('classes.students.destroy', [$class, $enrollment]))
            ->assertRedirect();

        $this->assertDatabaseMissing('enrollments', ['id' => $enrollment->id]);
    }

    public function test_lecturer_can_import_students_from_csv_and_skip_unknown_rows(): void
    {
        $lecturer = $this->lecturer();
        $class = $this->classRoom();
        $first = User::factory()->create([
            'name' => 'Impor Satu',
            'email' => 'impor.1@dlhypnowrite.test',
            'identifier' => '2027001',
            'role' => 'student',
        ]);
        $second = User::factory()->create([
            'name' => 'Impor Dua',
            'email' => 'impor.2@dlhypnowrite.test',
            'identifier' => '2027002',
            'role' => 'student',
        ]);

        $csv = "email,nama\n".$first->email."\n".$second->identifier."\ntidak-ada@dlhypnowrite.test\n";
        $path = tempnam(sys_get_temp_dir(), 'dlhw-csv').'.csv';
        file_put_contents($path, $csv);

        try {
            $response = $this->actingAs($lecturer)
                ->post(route('classes.students.import', $class), [
                    'file' => new UploadedFile($path, 'mahasiswa.csv', 'text/csv', null, true),
                ]);

            $response->assertRedirect();
            $this->assertStringContainsString('2 mahasiswa ditambahkan', (string) session('status'));
        } finally {
            @unlink($path);
        }

        $this->assertDatabaseHas('enrollments', ['class_id' => $class->id, 'user_id' => $first->id]);
        $this->assertDatabaseHas('enrollments', ['class_id' => $class->id, 'user_id' => $second->id]);
        $this->assertSame(2, Enrollment::where('class_id', $class->id)->whereIn('user_id', [$first->id, $second->id])->count());
    }

    public function test_lecturer_can_manage_enrollment_in_admin_panel(): void
    {
        $lecturer = $this->lecturer();
        $student = $this->student('alya');

        $this->actingAs($lecturer)->get('/admin/enrollments')->assertOk()->assertSee('Enrollment');
        $this->actingAs($lecturer)->get('/admin/enrollments/create')->assertOk();
        $this->actingAs($student)->get('/admin/enrollments')->assertForbidden();
    }

    private function lecturer(): User
    {
        return User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();
    }

    private function student(string $name): User
    {
        return User::where('email', $name.'@dlhypnowrite.test')->firstOrFail();
    }

    private function classRoom(): ClassRoom
    {
        return ClassRoom::where('code', 'MK-A')->firstOrFail();
    }
}
