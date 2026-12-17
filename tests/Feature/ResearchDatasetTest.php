<?php

namespace Tests\Feature;

use App\Models\ResearchDataset;
use App\Models\ResearchProject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResearchDatasetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('local');
    }

    public function test_student_can_upload_dataset_and_it_is_audited(): void
    {
        $student = $this->student('alya');

        $this->actingAs($student)
            ->post(route('research.datasets.store'), [
                'title' => 'Korpus Cerpen Mahasiswa',
                'description' => 'Data mentah penelitian literasi.',
                'category' => 'Korpus',
                'year' => 2026,
                'access_level' => 'private',
                'file' => UploadedFile::fake()->create('korpus.csv', 5, 'text/csv'),
            ])
            ->assertRedirect(route('research.datasets.index'));

        $dataset = ResearchDataset::where('owner_id', $student->id)->firstOrFail();
        $this->assertSame('private', $dataset->access_level);
        $this->assertNotNull($dataset->file_path);
        Storage::disk('local')->assertExists($dataset->file_path);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $student->id,
            'event' => 'dataset.uploaded',
        ]);
    }

    public function test_private_dataset_is_only_downloadable_by_owner_or_admin(): void
    {
        $owner = $this->student('alya');
        $other = $this->student('bagas');
        $dataset = $this->makeDataset($owner, 'private');

        $this->actingAs($owner)
            ->get(route('research.datasets.download', $dataset))
            ->assertOk();

        $this->assertDatabaseHas('activity_logs', ['event' => 'dataset.downloaded']);

        $this->actingAs($other)
            ->get(route('research.datasets.download', $dataset))
            ->assertForbidden();
    }

    public function test_public_dataset_is_downloadable_by_other_authenticated_users(): void
    {
        $owner = $this->student('alya');
        $other = $this->student('bagas');
        $dataset = $this->makeDataset($owner, 'public');

        $this->actingAs($other)
            ->get(route('research.datasets.download', $dataset))
            ->assertOk();
    }

    public function test_restricted_dataset_is_available_to_project_members_only(): void
    {
        $lecturer = User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();
        $member = $this->student('alya');
        $outsider = $this->student('bagas');
        $project = ResearchProject::create([
            'code' => 'PRJ-DATA-'.uniqid(),
            'title' => 'Proyek Data Terbatas',
            'leader_id' => $lecturer->id,
            'description' => 'Proyek uji akses dataset.',
            'field' => 'Literasi',
            'status' => 'active',
        ]);
        $project->members()->attach($member->id, ['role' => 'member']);
        $dataset = $this->makeDataset($lecturer, 'restricted', $project->id);

        $this->actingAs($member)
            ->get(route('research.datasets.download', $dataset))
            ->assertOk();

        $this->actingAs($outsider)
            ->get(route('research.datasets.download', $dataset))
            ->assertForbidden();
    }

    public function test_only_owner_or_admin_can_delete_dataset(): void
    {
        $owner = $this->student('alya');
        $other = $this->student('bagas');
        $dataset = $this->makeDataset($owner, 'public');

        $this->actingAs($other)
            ->delete(route('research.datasets.destroy', $dataset))
            ->assertForbidden();

        $this->actingAs($owner)
            ->delete(route('research.datasets.destroy', $dataset))
            ->assertRedirect(route('research.datasets.index'));

        $this->assertDatabaseMissing('research_datasets', ['id' => $dataset->id]);
        Storage::disk('local')->assertMissing($dataset->file_path);
    }

    private function makeDataset(User $owner, string $access, ?int $projectId = null): ResearchDataset
    {
        $path = 'datasets/'.$owner->id.'/uji-'.uniqid().'.csv';
        Storage::disk('local')->put($path, "id,nilai\n1,85\n");

        return ResearchDataset::create([
            'research_project_id' => $projectId,
            'owner_id' => $owner->id,
            'title' => 'Dataset Uji '.ucfirst($access),
            'description' => 'Dataset untuk pengujian akses.',
            'access_level' => $access,
            'license' => $access === 'public' ? 'CC BY 4.0' : 'private',
            'file_path' => $path,
        ]);
    }

    private function student(string $name): User
    {
        return User::where('email', $name.'@dlhypnowrite.test')->firstOrFail();
    }
}
