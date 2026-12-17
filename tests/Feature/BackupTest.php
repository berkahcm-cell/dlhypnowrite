<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;
use ZipArchive;

class BackupTest extends TestCase
{
    use RefreshDatabase;

    public function test_backup_archive_is_created_verified_and_can_be_restored(): void
    {
        $tempDir = storage_path('framework/testing/backup-'.uniqid());
        File::ensureDirectoryExists($tempDir);
        $databasePath = $tempDir.'/test.sqlite';
        $originalConnection = config('database.default');
        $originalDatabase = config('database.connections.sqlite.database');

        $pdo = new \PDO('sqlite:'.$databasePath);
        $pdo->exec('CREATE TABLE notes (id INTEGER PRIMARY KEY, body TEXT)');
        $pdo->exec("INSERT INTO notes (body) VALUES ('before-backup')");
        $pdo = null;

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => $databasePath,
        ]);
        $existingSafetyFiles = glob(storage_path('app/backups/pre-restore-*.sqlite')) ?: [];

        try {
            $this->artisan('dlhw:backup', ['--path' => $tempDir])->assertSuccessful();

            $archives = glob($tempDir.'/dlhw-backup-*.zip') ?: [];
            $this->assertCount(1, $archives);
            $archive = $archives[0];
            $this->assertFileExists($archive);

            $zip = new ZipArchive;
            $this->assertTrue($zip->open($archive) === true);
            $manifest = json_decode((string) $zip->getFromName('manifest.json'), true);
            $this->assertNotEmpty($manifest['database_sha256']);
            $this->assertNotFalse($zip->getFromName('database/database.sqlite'));
            $zip->close();

            $this->artisan('dlhw:restore', ['archive' => $archive, '--check' => true])->assertSuccessful();

            $pdo = new \PDO('sqlite:'.$databasePath);
            $pdo->exec("UPDATE notes SET body = 'after-backup'");
            $pdo = null;

            $this->artisan('dlhw:restore', ['archive' => $archive])->assertSuccessful();

            $pdo = new \PDO('sqlite:'.$databasePath);
            $this->assertSame('after-backup', $pdo->query('SELECT body FROM notes')->fetchColumn());
            $pdo = null;

            $this->artisan('dlhw:restore', ['archive' => $archive, '--force' => true])->assertSuccessful();

            $pdo = new \PDO('sqlite:'.$databasePath);
            $this->assertSame('before-backup', $pdo->query('SELECT body FROM notes')->fetchColumn());
            $pdo = null;
        } finally {
            config([
                'database.default' => $originalConnection,
                'database.connections.sqlite.database' => $originalDatabase,
            ]);

            foreach (glob(storage_path('app/backups/pre-restore-*.sqlite')) ?: [] as $file) {
                if (! in_array($file, $existingSafetyFiles, true)) {
                    @unlink($file);
                }
            }

            File::deleteDirectory($tempDir);
        }
    }
}
