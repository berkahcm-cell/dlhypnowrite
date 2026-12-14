<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExporter
{
    public function pdf(string $title, array $sections, string $filename): Response
    {
        $pdf = Pdf::loadView('reports.pdf', [
            'title' => $title,
            'sections' => $sections,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download($this->filename($filename).'.pdf');
    }

    public function xlsx(string $title, array $sections, string $filename): BinaryFileResponse
    {
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getProperties()
            ->setCreator('dlhypnowrite')
            ->setTitle($title)
            ->setDescription('Laporan dlhypnowrite Dr Mimin Sahmini');

        foreach ($sections as $index => $section) {
            $sheet = $index === 0 ? $spreadsheet->getActiveSheet() : $spreadsheet->createSheet();
            $sheet->setTitle($this->sheetTitle($section['title'], $index));

            $columnCount = max(1, count($section['columns']));
            $lastColumn = Coordinate::stringFromColumnIndex($columnCount);

            $sheet->mergeCells("A1:{$lastColumn}1");
            $sheet->setCellValueExplicit('A1', $title, DataType::TYPE_STRING);
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

            $sheet->mergeCells("A2:{$lastColumn}2");
            $sheet->setCellValueExplicit('A2', 'Dibuat: '.now()->format('d/m/Y H:i').' · '.$section['title'], DataType::TYPE_STRING);
            $sheet->getStyle('A2')->getFont()->setSize(9)->getColor()->setARGB('FF64748B');

            $headerRow = 4;
            foreach ($section['columns'] as $columnIndex => $header) {
                $coordinate = Coordinate::stringFromColumnIndex($columnIndex + 1).$headerRow;
                $sheet->setCellValueExplicit($coordinate, (string) $header, DataType::TYPE_STRING);
            }

            $styleRange = 'A'.$headerRow.':'.$lastColumn.$headerRow;
            $sheet->getStyle($styleRange)->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
            $sheet->getStyle($styleRange)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF6D28D9');
            $sheet->getStyle($styleRange)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

            $rowNumber = $headerRow + 1;
            if (empty($section['rows'])) {
                $sheet->setCellValueExplicit('A'.$rowNumber, 'Tidak ada data.', DataType::TYPE_STRING);
                $rowNumber++;
            } else {
                foreach ($section['rows'] as $row) {
                    foreach (array_values($row) as $columnIndex => $value) {
                        $coordinate = Coordinate::stringFromColumnIndex($columnIndex + 1).$rowNumber;
                        $this->writeCell($sheet, $coordinate, $value);
                    }
                    $rowNumber++;
                }
            }

            foreach (range(1, $columnCount) as $columnIndex) {
                $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($columnIndex))->setAutoSize(true);
            }

            $sheet->freezePane('A'.($headerRow + 1));
            $sheet->getStyle('A:A')->getAlignment()->setWrapText(false);
        }

        $temporaryPath = tempnam(sys_get_temp_dir(), 'dlhw-xlsx-');
        (new Xlsx($spreadsheet))->save($temporaryPath);
        $spreadsheet->disconnectWorksheets();

        return response()
            ->download($temporaryPath, $this->filename($filename).'.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }

    public function csv(string $title, array $sections, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($title, $sections) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [$title]);
            fputcsv($output, ['Dibuat', now()->format('d/m/Y H:i')]);

            foreach ($sections as $section) {
                fputcsv($output, []);
                fputcsv($output, [$section['title']]);
                fputcsv($output, array_map([$this, 'csvCell'], $section['columns']));

                if (empty($section['rows'])) {
                    fputcsv($output, ['Tidak ada data.']);
                    continue;
                }

                foreach ($section['rows'] as $row) {
                    fputcsv($output, array_map([$this, 'csvCell'], array_values($row)));
                }
            }

            fclose($output);
        }, $this->filename($filename).'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function writeCell($sheet, string $coordinate, mixed $value): void
    {
        if (is_int($value) || is_float($value)) {
            $sheet->setCellValue($coordinate, $value);

            return;
        }

        $sheet->setCellValueExplicit(
            $coordinate,
            $this->csvCell($value),
            DataType::TYPE_STRING,
        );
    }

    private function csvCell(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        $string = (string) $value;

        if ($string !== '' && in_array($string[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$string;
        }

        return $string;
    }

    private function filename(string $filename): string
    {
        return Str::slug($filename) ?: 'laporan';
    }

    private function sheetTitle(string $title, int $index): string
    {
        $clean = preg_replace('/[\\\\\\/\\?\\*\\[\\]:]/', '', $title) ?: 'Laporan';
        $clean = trim($clean);

        return Str::limit($clean, 28, '').($index > 0 ? ' '.($index + 1) : '');
    }
}
