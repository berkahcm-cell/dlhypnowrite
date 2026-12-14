<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_lecturer_can_open_all_report_pages(): void
    {
        $lecturer = User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($lecturer)->get(route('reports.index'))->assertOk()->assertSee('Laporan & analitik');
        $this->actingAs($lecturer)->get(route('reports.academic'))->assertOk()->assertSee('Ringkasan Akademik');
        $this->actingAs($lecturer)->get(route('reports.research'))->assertOk()->assertSee('Ide Penelitian');
        $this->actingAs($lecturer)->get(route('reports.pwa'))->assertOk()->assertSee('Perangkat Terdaftar');
    }

    public function test_student_cannot_access_reports_or_exports(): void
    {
        $student = User::where('email', 'alya@dlhypnowrite.test')->firstOrFail();

        $this->actingAs($student)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($student)->get(route('reports.academic'))->assertForbidden();
        $this->actingAs($student)
            ->get(route('reports.export', ['type' => 'academic', 'format' => 'pdf']))
            ->assertForbidden();
    }

    public function test_lecturer_can_export_each_report_as_pdf_excel_and_csv(): void
    {
        $lecturer = User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();

        $types = [
            'academic' => 'application/pdf',
            'research' => 'application/pdf',
            'pwa' => 'application/pdf',
        ];

        foreach ($types as $type => $pdfType) {
            foreach ([
                'pdf' => $pdfType,
                'xlsx' => 'spreadsheetml',
                'csv' => 'text/csv',
            ] as $format => $contentType) {
                $response = $this->actingAs($lecturer)
                    ->get(route('reports.export', ['type' => $type, 'format' => $format]));

                $response->assertOk();
                $this->assertStringContainsString($contentType, (string) $response->headers->get('content-type'));
            }
        }
    }

    public function test_academic_report_can_be_filtered_by_class(): void
    {
        $lecturer = User::where('email', 'mimin@dlhypnowrite.test')->firstOrFail();
        $class = $lecturer->taughtCourses()->firstOrFail()->classes()->firstOrFail();

        $this->actingAs($lecturer)
            ->get(route('reports.academic', ['class_id' => $class->id]))
            ->assertOk()
            ->assertSee($class->course->name);
    }
}
