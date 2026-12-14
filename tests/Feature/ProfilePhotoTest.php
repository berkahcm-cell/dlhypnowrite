<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('public');
    }

    public function test_student_can_upload_a_profile_photo_and_it_is_publicly_served(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($student)
            ->put(route('profile.photo.update'), [
                'photo' => UploadedFile::fake()->image('foto-profil.jpg', 500, 500),
            ])
            ->assertRedirect();

        $student->refresh();

        $this->assertStringStartsWith('avatars/', $student->avatar_path);
        Storage::disk('public')->assertExists($student->avatar_path);

        $response = $this->get(route('profile.avatar', $student));
        $response->assertOk();
        $this->assertStringStartsWith('image/', (string) $response->headers->get('content-type'));

        $this->actingAs($student)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('/avatars/'.$student->id, false);
    }

    public function test_replacing_photo_deletes_the_previous_file(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($student)->put(route('profile.photo.update'), [
            'photo' => UploadedFile::fake()->image('pertama.jpg', 300, 300),
        ]);

        $firstPath = $student->fresh()->avatar_path;

        $this->actingAs($student)->put(route('profile.photo.update'), [
            'photo' => UploadedFile::fake()->image('kedua.png', 300, 300),
        ]);

        $secondPath = $student->fresh()->avatar_path;

        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);
    }

    public function test_photo_must_be_a_supported_image_within_the_size_limit(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($student)
            ->put(route('profile.photo.update'), [
                'photo' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('photo');

        $this->assertNull($student->fresh()->avatar_path);
    }

    public function test_student_can_remove_their_photo_and_missing_photo_returns_404(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($student)->put(route('profile.photo.update'), [
            'photo' => UploadedFile::fake()->image('foto.webp', 300, 300),
        ]);

        $path = $student->fresh()->avatar_path;

        $this->actingAs($student)
            ->delete(route('profile.photo.destroy'))
            ->assertRedirect();

        $this->assertNull($student->fresh()->avatar_path);
        Storage::disk('public')->assertMissing($path);
        $this->get(route('profile.avatar', $student))->assertNotFound();
    }

    public function test_avatar_url_is_available_to_filament_panel(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();
        $this->assertNull($student->getFilamentAvatarUrl());

        $this->actingAs($student)->put(route('profile.photo.update'), [
            'photo' => UploadedFile::fake()->image('foto.jpg', 300, 300),
        ]);

        $this->assertStringContainsString('/avatars/'.$student->id, (string) $student->fresh()->getFilamentAvatarUrl());
    }
}
