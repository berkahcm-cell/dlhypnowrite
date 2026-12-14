<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class BackupApplication extends Command
{
    protected $signature = 'dlhw:backup {--path= : Direktori tujuan arsip backup}';

    protected $description = 'Membuat arsip backup database dan file storage aplikasi';

    public function handle(BackupService $backups): int
    {
        try {
            $result = $backups->create($this->option('path') ?: null);
        } catch (\Throwable $exception) {
            $this->error('Backup gagal: '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info('Backup berhasil dibuat.');
        $this->line('Lokasi : '.$result['path']);
        $this->line('Ukuran : '.number_format($result['size'], 0, ',', '.').' byte');
        $this->line('Database: '.$result['manifest']['database_entry']);
        $this->line('File storage: '.$result['manifest']['storage_file_count']);

        return self::SUCCESS;
    }
}
