<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_admin_command_creates_an_active_administrator(): void
    {
        $this->artisan('dlhw:create-admin', [
            'email' => 'admin-baru@dlhypnowrite.test',
            '--name' => 'Admin Baru',
            '--password' => 'rahasia-kuat-123',
        ])->assertSuccessful();

        $user = User::where('email', 'admin-baru@dlhypnowrite.test')->firstOrFail();

        $this->assertTrue($user->isAdmin());
        $this->assertTrue($user->is_active);
        $this->assertSame('Admin Baru', $user->name);
        $this->assertTrue(Hash::check('rahasia-kuat-123', $user->password));
    }

    public function test_create_admin_command_rejects_short_password_and_invalid_email(): void
    {
        $this->artisan('dlhw:create-admin', [
            'email' => 'bukan-email',
            '--password' => 'rahasia-kuat-123',
        ])->assertFailed();

        $this->artisan('dlhw:create-admin', [
            'email' => 'admin-baru@dlhypnowrite.test',
            '--password' => 'pendek',
        ])->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'admin-baru@dlhypnowrite.test']);
    }
}
