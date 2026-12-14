<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PwaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_manifest_and_service_worker_assets_exist_and_are_valid(): void
    {
        $manifestPath = public_path('manifest.webmanifest');
        $this->assertFileExists($manifestPath);
        $this->assertFileExists(public_path('sw.js'));

        $manifest = json_decode(File::get($manifestPath), true);
        $this->assertSame('dlhypnowrite', $manifest['short_name']);
        $this->assertSame('standalone', $manifest['display']);
        $this->assertNotEmpty($manifest['icons']);
    }

    public function test_authenticated_user_can_register_device(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($student)
            ->postJson(route('pwa.devices.register'), [
                'device_id' => 'test-device-001',
                'name' => 'Perangkat Uji',
                'browser' => 'Chrome',
                'platform' => 'Windows',
            ])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('pwa_devices', [
            'user_id' => $student->id,
            'device_id' => 'test-device-001',
            'is_active' => true,
        ]);
    }

    public function test_pwa_dashboard_is_available_to_students(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($student)
            ->get(route('pwa.index'))
            ->assertOk()
            ->assertSee('PWA & perangkat');
    }
}
