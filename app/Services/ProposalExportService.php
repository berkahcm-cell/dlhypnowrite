<?php

namespace App\Services;

use App\Models\ResearchProposal;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ProposalExportService
{
    public function pdf(ResearchProposal $proposal): Response
    {
        $proposal->loadMissing(['user', 'idea', 'sections']);

        return Pdf::loadView('research.proposals.pdf', [
            'proposal' => $proposal,
            'generatedAt' => now(),
        ])->setPaper('a4')->download($this->filename($proposal).'.pdf');
    }

    public function docx(ResearchProposal $proposal): BinaryFileResponse
    {
        $proposal->loadMissing(['user', 'idea', 'sections']);
        $phpWord = new PhpWord;
        $phpWord->getDocInfo()
            ->setCreator('dlhypnowrite')
            ->setTitle($proposal->title)
            ->setDescription('Proposal penelitian dlhypnowrite');

        $section = $phpWord->addSection([
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1100,
            'marginRight' => 1100,
        ]);

        $section->addTitle($proposal->title, 1);
        $section->addText('Diajukan oleh: '.($proposal->user?->name ?? '—'), ['name' => 'Arial', 'size' => 10, 'color' => '475569']);

        if ($proposal->user?->identifier) {
            $section->addText('NIM/NIDN: '.$proposal->user->identifier, ['name' => 'Arial', 'size' => 10, 'color' => '475569']);
        }

        $section->addText('Status: '.ucfirst(str_replace('_', ' ', $proposal->status)).' · Versi per '.now()->format('d/m/Y'), ['name' => 'Arial', 'size' => 10, 'color' => '475569']);

        if ($proposal->idea) {
            $section->addText('Ide penelitian: '.$proposal->idea->title, ['name' => 'Arial', 'size' => 10, 'color' => '475569']);
        }

        $section->addTextBreak(1);

        foreach ($proposal->sections()->orderBy('sort_order')->get() as $item) {
            $section->addTitle($item->title, 2);
            $content = trim((string) $item->content);

            if ($content === '') {
                $section->addText('Belum diisi.', ['name' => 'Arial', 'size' => 11, 'italic' => true, 'color' => '64748B']);
                continue;
            }

            foreach (preg_split('/\r\n|\r|\n/', $content) as $line) {
                if (trim($line) === '') {
                    $section->addTextBreak(1);
                    continue;
                }

                $section->addText($line, ['name' => 'Arial', 'size' => 11], ['spaceAfter' => 80]);
            }
        }

        $section->addTextBreak(2);
        $section->addText(
            'Dokumen ini dihasilkan otomatis oleh dlhypnowrite — Dr Mimin Sahmini. Periksa kembali isi sebelum diajukan.',
            ['name' => 'Arial', 'size' => 9, 'italic' => true, 'color' => '64748B'],
        );

        $temporaryPath = tempnam(sys_get_temp_dir(), 'dlhw-proposal-');
        IOFactory::createWriter($phpWord, 'Word2007')->save($temporaryPath);

        return response()->download($temporaryPath, $this->filename($proposal).'.docx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    private function filename(ResearchProposal $proposal): string
    {
        return 'proposal-'.Str::slug($proposal->title).'-'.now()->format('Ymd');
    }
}
