<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\Process\Process;
use Throwable;

class AdminBackupController extends Controller
{
    public function index(): View
    {
        $backupDirectory = $this->backupDirectory();
        $backups = collect(glob($backupDirectory.DIRECTORY_SEPARATOR.'tripplan_backup_*.aes') ?: [])
            ->map(fn (string $path): array => [
                'filename' => basename($path),
                'size' => filesize($path),
                'created_at' => filemtime($path),
            ])
            ->sortByDesc('created_at')
            ->values();

        return view('admin.backups', ['backups' => $backups]);
    }

    public function create(Request $request): RedirectResponse
    {
        $database = $this->postgresConnection();
        $this->ensureBackupDirectory();
        $filename = 'tripplan_backup_'.now()->format('Ymd_His').'_'.bin2hex(random_bytes(6)).'.aes';
        $path = $this->backupDirectory().DIRECTORY_SEPARATOR.$filename;
        $process = new Process([
            $this->binary('pg_dump'),
            '--host='.$database['host'],
            '--port='.$database['port'],
            '--username='.$database['username'],
            '--no-password',
            '--clean',
            '--if-exists',
            '--no-owner',
            '--no-privileges',
            $database['database'],
        ], base_path(), $this->databaseEnvironment($database));
        $process->setTimeout(300);

        try {
            $process->mustRun();
            $encryptedBackup = Crypt::encryptString($process->getOutput());

            if (file_put_contents($path, $encryptedBackup, LOCK_EX) === false) {
                throw new \RuntimeException('The encrypted backup file could not be written.');
            }
        } catch (Throwable $exception) {
            if (is_file($path)) {
                unlink($path);
            }

            Log::error('TripPlan database backup failed.', ['exception' => $exception::class]);

            return back()->withErrors(['backup' => 'Backup failed. Check that PostgreSQL 19 tools and the database connection are available.']);
        }

        $this->recordSecurityEvent($request, 'database_backup_created');

        return back()->with('status', 'Encrypted database backup created successfully.');
    }

    public function download(string $filename): BinaryFileResponse
    {
        $path = $this->existingBackupPath($filename);

        return response()->download($path, $filename, ['Content-Type' => 'application/octet-stream']);
    }

    public function restore(Request $request, string $filename): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'confirmation' => ['required', Rule::in(['RESTORE'])],
        ]);

        $backupPath = $this->existingBackupPath($filename);
        $database = $this->postgresConnection();
        $this->ensureBackupDirectory();
        $restorePath = $this->backupDirectory().DIRECTORY_SEPARATOR.'restore_'.bin2hex(random_bytes(12)).'.sql';

        try {
            $sqlDump = Crypt::decryptString(file_get_contents($backupPath));

            if (file_put_contents($restorePath, $sqlDump, LOCK_EX) === false) {
                throw new \RuntimeException('The temporary restore file could not be written.');
            }

            $process = new Process([
                $this->binary('psql'),
                '--host='.$database['host'],
                '--port='.$database['port'],
                '--username='.$database['username'],
                '--no-password',
                '--dbname='.$database['database'],
                '--set=ON_ERROR_STOP=1',
                '--single-transaction',
                '--file='.$restorePath,
            ], base_path(), $this->databaseEnvironment($database));
            $process->setTimeout(600);
            $process->mustRun();
        } catch (Throwable $exception) {
            Log::error('TripPlan database restore failed.', ['exception' => $exception::class]);

            return back()->withErrors(['restore' => 'Restore failed. Check the PostgreSQL connection and backup file.']);
        } finally {
            if (is_file($restorePath)) {
                unlink($restorePath);
            }
        }

        $this->recordSecurityEvent($request, 'database_backup_restored');

        return redirect()->route('admin.backups.index')->with('status', 'Database restored from the selected backup.');
    }

    /** @return array{host: string, port: string, database: string, username: string, password: string} */
    private function postgresConnection(): array
    {
        $database = config('database.connections.pgsql');
        abort_unless(is_array($database) && filled($database['database'] ?? null), 503, 'PostgreSQL is not configured.');

        return [
            'host' => (string) ($database['host'] ?? '127.0.0.1'),
            'port' => (string) ($database['port'] ?? '5432'),
            'database' => (string) $database['database'],
            'username' => (string) ($database['username'] ?? ''),
            'password' => (string) ($database['password'] ?? ''),
        ];
    }

    /** @param array{host: string, port: string, database: string, username: string, password: string} $database
     * @return array<string, string>
     */
    private function databaseEnvironment(array $database): array
    {
        return ['PGPASSWORD' => $database['password']];
    }

    private function binary(string $name): string
    {
        $configuredPath = config('backup.'.$name.'_binary');
        abort_unless(is_string($configuredPath) && is_file($configuredPath), 503, 'PostgreSQL client tools are not available.');

        return $configuredPath;
    }

    private function backupDirectory(): string
    {
        return storage_path('app/private/backups');
    }

    private function ensureBackupDirectory(): void
    {
        if (! is_dir($this->backupDirectory())) {
            mkdir($this->backupDirectory(), 0700, true);
        }
    }

    private function existingBackupPath(string $filename): string
    {
        abort_unless(preg_match('/^tripplan_backup_[0-9]{8}_[0-9]{6}_[a-f0-9]{12}\.aes$/', $filename) === 1, 404);

        $path = $this->backupDirectory().DIRECTORY_SEPARATOR.$filename;
        abort_unless(is_file($path), 404);

        return $path;
    }

    private function recordSecurityEvent(Request $request, string $event): void
    {
        AuditLog::create([
            'user_id' => $request->user()->id,
            'event' => $event,
            'email' => $request->user()->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
