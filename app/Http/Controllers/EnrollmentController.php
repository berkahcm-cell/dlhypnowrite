<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(Request $request, ClassRoom $class): View
    {
        $this->authorizeManager($request, $class);

        return view('enrollments.index', [
            'class' => $class->load(['course', 'academicYear']),
            'enrollments' => $class->enrollments()->with('user')->latest('enrolled_at')->get(),
        ]);
    }

    public function store(Request $request, ClassRoom $class): RedirectResponse
    {
        $this->authorizeManager($request, $class);

        $validated = $request->validate([
            'identifier' => ['required', 'string', 'max:100'],
        ]);

        $term = trim($validated['identifier']);
        $student = $this->findStudent($term);

        if (! $student) {
            return back()->withErrors(['identifier' => 'Mahasiswa dengan email atau NIM tersebut tidak ditemukan.'])->withInput();
        }

        if ($class->enrollments()->where('user_id', $student->id)->exists()) {
            return back()->withErrors(['identifier' => 'Mahasiswa sudah terdaftar di kelas ini.'])->withInput();
        }

        $class->enrollments()->create([
            'user_id' => $student->id,
            'status' => 'active',
            'enrolled_at' => now(),
        ]);

        return back()->with('status', 'Mahasiswa '.$student->name.' berhasil ditambahkan ke kelas.');
    }

    public function import(Request $request, ClassRoom $class): RedirectResponse
    {
        $this->authorizeManager($request, $class);

        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:1024'],
        ], [
            'file.required' => 'Pilih file CSV terlebih dahulu.',
            'file.mimes' => 'File harus berformat CSV atau TXT.',
            'file.max' => 'Ukuran file maksimal 1 MB.',
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');

        if ($handle === false) {
            return back()->withErrors(['file' => 'File tidak dapat dibaca.']);
        }

        $firstLine = fgets($handle);
        $delimiter = $firstLine !== false && substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        rewind($handle);

        $added = 0;
        $skipped = 0;
        $errors = [];
        $rowNumber = 0;

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rowNumber++;

            if ($rowNumber > 2000) {
                $errors[] = 'Batas 2000 baris tercapai; sisa baris tidak diproses.';
                break;
            }

            $student = null;

            foreach ($row as $cell) {
                $cell = trim((string) $cell, " \t\n\r\0\x0B\xEF\xBB\xBF");

                if ($cell === '') {
                    continue;
                }

                $student = $this->findStudent($cell);

                if ($student) {
                    break;
                }
            }

            if (! $student) {
                if ($rowNumber === 1) {
                    continue;
                }

                $skipped++;

                if (count($errors) < 10) {
                    $errors[] = 'Baris '.$rowNumber.': email/NIM mahasiswa tidak ditemukan.';
                }

                continue;
            }

            if ($class->enrollments()->where('user_id', $student->id)->exists()) {
                $skipped++;

                continue;
            }

            $class->enrollments()->create([
                'user_id' => $student->id,
                'status' => 'active',
                'enrolled_at' => now(),
            ]);
            $added++;
        }

        fclose($handle);

        return back()
            ->with('status', "Impor selesai: {$added} mahasiswa ditambahkan, {$skipped} baris dilewati.")
            ->with('import_errors', $errors);
    }

    public function destroy(Request $request, ClassRoom $class, Enrollment $enrollment): RedirectResponse
    {
        $this->authorizeManager($request, $class);
        abort_unless($enrollment->class_id === $class->id, 404);

        $enrollment->delete();

        return back()->with('status', 'Mahasiswa dikeluarkan dari kelas.');
    }

    private function findStudent(string $term): ?User
    {
        $term = strtolower(trim($term));

        return User::query()
            ->where('role', 'student')
            ->where(function ($query) use ($term) {
                $query->whereRaw('LOWER(email) = ?', [$term])
                    ->orWhereRaw('LOWER(identifier) = ?', [$term]);
            })
            ->first();
    }

    private function authorizeManager(Request $request, ClassRoom $class): void
    {
        $user = $request->user();

        abort_unless(
            $user->isAdmin()
                || $class->lecturer_id === $user->id
                || $class->course?->lecturer_id === $user->id,
            403,
        );
    }
}
