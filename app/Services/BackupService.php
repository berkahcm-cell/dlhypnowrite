<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use RuntimeException;
use Symfony\Component\Process\Process;
use ZipArchive;

class BackupService
{
    /**
     * Create a ZIP archive containing a database dump and private/public storage files.
     *
     * @return array{path: string, filename: string, size: int, manifest: array<string, mixed>}
     */
    public function create(?string $destinationDirectory = null): array
    {
        $destinationDirectory ??= storage_path('app/backups');
        File::ensureDirectoryExists($destinationDirectory, 0775);

        $timestamp = now()->format('Ymd-His');
        $archivePath = rtrim($destinationDirectory, DIRECTORY_SEPARATOR)
            .DIRECTORY_SEPARATOR.'dlhw-backup-'.$timestamp.'.zip';

        $zip = new ZipArchive;

        if ($zip->open($archivePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Tidak dapat membuat arsip backup: '.$archivePath);
        }

        try {
            $connection = (string) config('database.default');
            $manifest = [
                'application' => config('app.name'),
                'version' => config('app.version'),
                'created_at' => now()->toIso8601String(),
                'database_connection' => $connection,
                'storage_files' => [],
            ];

            if ($connection === 'sqlite') {
                $databasePath = (string) config('database.connections.sqlite.database');

                if ($databasePath === ':memory:' || ! is_file($databasePath)) {
                    throw new RuntimeException('Database SQLite tidak ditemukan: '.$databasePath);
                }

                $databaseEntry = 'database/database.sqlite';
                $zip->addFile($databasePath, $databaseEntry);
                $manifest['database_entry'] = $databaseEntry;
                $manifest['database_sha256'] = hash_file('sha256', $databasePath);
                $manifest['database_size'] = filesize($databasePath);
            } elseif ($connection === 'mysql') {
                $databaseEntry = 'database/mysql.sql';
                $sql = $this->dumpMysql();
                $zip->addFromString($databaseEntry, $sql);
                $manifest['database_entry'] = $databaseEntry;
                $manifest['database_sha256'] = hash('sha256', $sql);
                $manifest['database_size'] = strlen($sql);
            } elseif ($connection === 'pgsql') {
                $databaseEntry = 'database/postgres.sql';
                $sql = $this->dumpPostgres();
                $zip->addFromString($databaseEntry, $sql);
                $manifest['database_entry'] = $databaseEntry;
                $manifest['database_sha256'] = hash('sha256', $sql);
                $manifest['database_size'] = strlen($sql);
            } else {
                throw new RuntimeException('Koneksi database belum didukung untuk backup: '.$connection);
            }

            foreach ([
                storage_path('app/private') => 'storage/app/private',
                storage_path('app/public') => 'storage/app/public',
            ] as $source => $prefix) {
                if (! is_dir($source)) {
                    continue;
                }

                $iterator = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS),
                );

                foreach ($iterator as $file) {
                    if (! $file->isFile() || $file->isLink()) {
                        continue;
                    }

                    $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($source) + 1));
                    $entry = $prefix.'/'.$relative;
                    $zip->addFile($file->getPathname(), $entry);
                    $manifest['storage_files'][] = $entry;
                }
            }

            $manifest['storage_file_count'] = count($manifest['storage_files']);
            $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        } finally {
            $zip->close();
        }

        if (! is_file($archivePath)) {
            throw new RuntimeException('Arsip backup gagal dibuat.');
        }

        return [
            'path' => $archivePath,
            'filename' => basename($archivePath),
            'size' => filesize($archivePath),
            'manifest' => $manifest,
        ];
    }

    /**
     * Verify archive integrity and database checksum without modifying anything.
     *
     * @return array<string, mixed>
     */
    public function inspect(string $archivePath): array
    {
        if (! is_file($archivePath)) {
            throw new RuntimeException('Arsip backup tidak ditemukan: '.$archivePath);
        }

        $zip = new ZipArchive;

        if ($zip->open($archivePath) !== true) {
            throw new RuntimeException('Arsip backup tidak dapat dibuka.');
        }

        try {
            $manifestJson = $zip->getFromName('manifest.json');

            if ($manifestJson === false) {
                throw new RuntimeException('manifest.json tidak ditemukan di dalam arsip.');
            }

            $manifest = json_decode($manifestJson, true);

            if (! is_array($manifest) || empty($manifest['database_entry'])) {
                throw new RuntimeException('Manifest backup tidak valid.');
            }

            $databaseContent = $zip->getFromName($manifest['database_entry']);

            if ($databaseContent === false) {
                throw new RuntimeException('File database tidak ditemukan di dalam arsip.');
            }

            $expected = (string) ($manifest['database_sha256'] ?? '');

            if ($expected === '' || ! hash_equals($expected, hash('sha256', $databaseContent))) {
                throw new RuntimeException('Checksum database backup tidak cocok.');
            }

            $manifest['verified'] = true;

            return $manifest;
        } finally {
            $zip->close();
        }
    }

    /**
     * Restore an archive. The caller must explicitly pass force=true.
     *
     * @return array{restored: bool, manifest: array<string, mixed>, safety_backup?: string}
     */
    public function restore(string $archivePath, bool $force = false): array
    {
        $manifest = $this->inspect($archivePath);

        if (! $force) {
            return [
                'restored' => false,
                'manifest' => $manifest,
            ];
        }

        $zip = new ZipArchive;

        if ($zip->open($archivePath) !== true) {
            throw new RuntimeException('Arsip backup tidak dapat dibuka.');
        }

        try {
            $databaseContent = $zip->getFromName($manifest['database_entry']);

            if ($databaseContent === false) {
                throw new RuntimeException('File database tidak ditemukan di dalam arsip.');
            }

            $connection = (string) config('database.default');
            $safetyBackup = null;

            if ($connection === 'sqlite') {
                $target = (string) config('database.connections.sqlite.database');

                if ($target === ':memory:') {
                    throw new RuntimeException('Restore ke database in-memory tidak didukung.');
                }

                File::ensureDirectoryExists(dirname($target), 0775);
                File::ensureDirectoryExists(storage_path('app/backups'), 0775);
                $safetyBackup = storage_path('app/backups/pre-restore-'.now()->format('Ymd-His').'.sqlite');

                if (is_file($target)) {
                    File::copy($target, $safetyBackup);
                }

                $temporaryTarget = $target.'.restore-tmp';
                file_put_contents($temporaryTarget, $databaseContent);

                if (is_file($target)) {
                    File::delete($target);
                }

                File::move($temporaryTarget, $target);
            } elseif ($connection === 'mysql') {
                File::ensureDirectoryExists(storage_path('app/backups'), 0775);
                $safetyBackup = storage_path('app/backups/pre-restore-'.now()->format('Ymd-His').'.sql');

                try {
                    file_put_contents($safetyBackup, $this->dumpMysql());
                } catch (\Throwable) {
                    $safetyBackup = null;
                }

                $this->restoreMysql($databaseContent);
            } elseif ($connection === 'pgsql') {
                $this->restorePostgres($databaseContent);
            } else {
                throw new RuntimeException('Koneksi database belum didukung untuk restore: '.$connection);
            }

            foreach ($manifest['storage_files'] ?? [] as $entry) {
                if (! str_starts_with($entry, 'storage/app/') || str_contains($entry, '..')) {
                    continue;
                }

                $relative = substr($entry, strlen('storage/app/'));
                $target = storage_path('app/'.$relative);
                $content = $zip->getFromName($entry);

                if ($content === false) {
                    continue;
                }

                File::ensureDirectoryExists(dirname($target), 0775);
                file_put_contents($target, $content);
            }
        } finally {
            $zip->close();
        }

        return [
            'restored' => true,
            'manifest' => $manifest,
            'safety_backup' => $safetyBackup ?? null,
        ];
    }

    private function dumpPostgres(): string
    {
        $connection = config('database.connections.pgsql');
        $process = new Process([
            $connection['dump_binary_path'] ?? 'pg_dump',
            '-h', (string) $connection['host'],
            '-p', (string) $connection['port'],
            '-U', (string) $connection['username'],
            '-d', (string) $connection['database'],
            '--no-owner',
            '--no-acl',
            '--clean',
            '--if-exists',
        ], null, $this->postgresEnvironment((string) $connection['password']));

        $process->setTimeout(300);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new RuntimeException('pg_dump gagal: '.trim($process->getErrorOutput()));
        }

        return $process->getOutput();
    }

    private function restorePostgres(string $sql): void
    {
        $connection = config('database.connections.pgsql');
        $process = new Process([
            $connection['restore_binary_path'] ?? 'psql',
            '-h', (string) $connection['host'],
            '-p', (string) $connection['port'],
            '-U', (string) $connection['username'],
            '-d', (string) $connection['database'],
            '-v', 'ON_ERROR_STOP=1',
        ], null, $this->postgresEnvironment((string) $connection['password']));

        $process->setTimeout(600);
        $process->setInput($sql);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new RuntimeException('psql restore gagal: '.trim($process->getErrorOutput()));
        }
    }

    private function postgresEnvironment(string $password): array
    {
        return [
            'PGPASSWORD' => $password,
            'PATH' => getenv('PATH') ?: '/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin',
        ];
    }

    private function dumpMysql(): string
    {
        $connection = config('database.connections.mysql');
        $process = new Process([
            $connection['dump_binary_path'] ?? 'mysqldump',
            '-h', (string) $connection['host'],
            '-P', (string) $connection['port'],
            '-u', (string) $connection['username'],
            '--single-transaction',
            '--routines',
            '--triggers',
            '--no-tablespaces',
            '--default-character-set=utf8mb4',
            (string) $connection['database'],
        ], null, $this->mysqlEnvironment((string) $connection['password']));

        $process->setTimeout(300);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new RuntimeException('mysqldump gagal: '.trim($process->getErrorOutput()));
        }

        return $process->getOutput();
    }

    private function restoreMysql(string $sql): void
    {
        $connection = config('database.connections.mysql');
        $process = new Process([
            $connection['restore_binary_path'] ?? 'mysql',
            '-h', (string) $connection['host'],
            '-P', (string) $connection['port'],
            '-u', (string) $connection['username'],
            '--default-character-set=utf8mb4',
            (string) $connection['database'],
        ], null, $this->mysqlEnvironment((string) $connection['password']));

        $process->setTimeout(600);
        $process->setInput($sql);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new RuntimeException('mysql restore gagal: '.trim($process->getErrorOutput()));
        }
    }

    private function mysqlEnvironment(string $password): array
    {
        return [
            'MYSQL_PWD' => $password,
            'PATH' => getenv('PATH') ?: '/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin',
        ];
    }
}
