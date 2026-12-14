<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\ClassRoom;
use App\Models\LearningMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_security_headers_are_present_on_public_pages(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertStringContainsString('script-src', (string) $response->headers->get('Content-Security-Policy-Report-Only'));
    }

    public function test_guest_is_redirected_from_sensitive_routes(): void
    {
        foreach (['/dashboard', '/reports', '/notifications', '/quizzes', '/pwa', '/profile'] as $path) {
            $this->get($path)->assertRedirect('/login');
        }
    }

    public function test_student_cannot_access_reports_admin_or_audit_log(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($student)->get('/reports')->assertForbidden();
        $this->actingAs($student)->get('/admin')->assertForbidden();
        $this->actingAs($student)->get('/admin/activity-logs')->assertForbidden();
    }

    public function test_successful_login_and_logout_are_audited(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $student->id,
            'event' => 'login',
        ]);

        $this->post('/logout')->assertRedirect('/');

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $student->id,
            'event' => 'logout',
        ]);
    }

    public function test_failed_login_is_audited_without_storing_password(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'kata-sandi-salah',
        ])->assertSessionHasErrors('email');

        $log = ActivityLog::where('event', 'login.failed')->where('user_id', $student->id)->firstOrFail();

        $this->assertStringContainsString($student->email, $log->description);
        $this->assertStringNotContainsString('kata-sandi-salah', $log->description);
    }

    public function test_login_is_rate_limited_after_repeated_failures(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $student->email,
                'password' => 'salah-'.$i,
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post('/login', [
            'email' => $student->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak', (string) session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_private_material_download_requires_class_access(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $outsider = User::factory()->create(['role' => 'student']);
        $class = ClassRoom::where('code', 'MK-A')->firstOrFail();
        $path = 'materials/private-qa-file.txt';

        Storage::disk('local')->put($path, 'materi privat');

        $material = LearningMaterial::create([
            'class_id' => $class->id,
            'created_by' => $class->lecturer_id,
            'title' => 'Materi Privat untuk Uji Akses',
            'slug' => 'materi-privat-untuk-uji-akses',
            'type' => 'document',
            'content' => 'Isi materi privat.',
            'file_path' => $path,
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->actingAs($outsider)
            ->get(route('materials.download', $material))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('materials.download', $material))
            ->assertOk();

        Storage::disk('local')->delete($path);
    }

    public function test_lecturer_can_view_audit_log_entries_in_admin(): void
    {
        $lecturer = User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();

        ActivityLog::create([
            'user_id' => $lecturer->id,
            'event' => 'login',
            'description' => 'Audit QA entry',
            'ip_address' => '127.0.0.1',
        ]);

        $this->actingAs($lecturer)
            ->get('/admin/activity-logs')
            ->assertOk()
            ->assertSee('Audit QA entry');
    }
}
