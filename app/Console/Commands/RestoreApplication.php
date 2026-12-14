<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class RestoreApplication extends Command
{
    protected $signature = 'dlhw:restore
        {archive : Path arsip backup .zip}
        {--force : Benar-benar memulihkan database dan file storage}
        {--check : Hanya memverifikasi arsip tanpa mengubah apa pun}';

    protected $description = 'Memverifikasi atau memulihkan aplikasi dari arsip backup';

    public function handle(BackupService $backups): int
    {
        $archive = (string) $this->argument('archive');
        $force = (bool) $this->option('force') && ! $this->option('check');

        try {
            if (! $force) {
                $manifest = $backups->inspect($archive);

                $this->info('Arsip backup valid dan checksum database cocok.');
                $this->line('Dibuat   : '.($manifest['created_at'] ?? '—'));
                $this->line('Database : '.$manifest['database_entry']);
                $this->line('File     : '.count($manifest['storage_files'] ?? []));

                if (! $this->option('check')) {
                    $this->warn('Tidak ada data yang diubah. Jalankan ulang dengan --force untuk memulihkan.');
                }

                return self::SUCCESS;
            }

            $result = $backups->restore($archive, true);

            $this->info('Restore selesai.');
            $this->line('Database : '.$result['manifest']['database_entry']);

            if (! empty($result['safety_backup'])) {
                $this->line('Salinan pengaman database sebelumnya: '.$result['safety_backup']);
            }

            $this->warn('Jalankan php artisan optimize:clear dan periksa aplikasi setelah restore.');

            return self::SUCCESS;
        } catch (\Throwable $exception) {
            $this->error('Restore gagal: '.$exception->getMessage());

            return self::FAILURE;
        }
    }
}
