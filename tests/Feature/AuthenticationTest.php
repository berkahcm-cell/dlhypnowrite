<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_student_can_login_and_reach_dashboard(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($student);
        $this->get('/dashboard')->assertOk()->assertSee('Tenggat terdekat');
    }

    public function test_inactive_user_cannot_login(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $student->update(['is_active' => false]);

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_student_cannot_access_filament_admin_panel(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($student)->get('/admin')->assertForbidden();
    }

    public function test_lecturer_can_access_filament_admin_panel(): void
    {
        $lecturer = User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($lecturer)->get('/admin')->assertOk();
    }
}
