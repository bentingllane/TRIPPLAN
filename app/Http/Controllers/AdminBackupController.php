<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use Throwable;

class AdminBackupController extends Controller
{
    private const SNAPSHOT_HEADER = "TRIPPLAN-POSTGRES-SNAPSHOT-V1\n";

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

        try {
            $encryptedBackup = Crypt::encryptString($this->createDatabaseSnapshot());

            if (file_put_contents($path, $encryptedBackup, LOCK_EX) === false) {
                throw new \RuntimeException('The encrypted backup file could not be written.');
            }
        } catch (Throwable $exception) {
            if (is_file($path)) {
                unlink($path);
            }

            Log::error('TripPlan database backup failed.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
                'database_host' => $database['host'],
                'database_port' => $database['port'],
                'database_name' => $database['database'],
                'database_user' => $database['username'],
            ]);

            return back()->withErrors(['backup' => $this->failureMessage($exception, 'Backup failed. Check that PostgreSQL tools and the database connection are available.')]);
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
        $restorePath = $this->backupDirectory().DIRECTORY_SEPARATOR.'restore_'.bin2hex(random_bytes(12)).'.tmp';
        try {
            $backupContents = Crypt::decryptString(file_get_contents($backupPath));

            if (str_starts_with($backupContents, self::SNAPSHOT_HEADER)) {
                $this->restoreDatabaseSnapshot($backupContents);
            } else {
                $this->restoreLegacyDatabaseDump($backupContents, $database, $restorePath);
            }
        } catch (Throwable $exception) {
            Log::error('TripPlan database restore failed.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return back()->withErrors(['restore' => $this->failureMessage($exception, 'Restore failed. Check the PostgreSQL connection and backup file.')]);
        } finally {
            if (is_file($restorePath)) {
                unlink($restorePath);
            }

        }

        $this->recordSecurityEvent($request, 'database_backup_restored');

        return redirect()->route('admin.backups.index')->with('status', 'Database restored from the selected backup.');
    }

    private function createDatabaseSnapshot(): string
    {
        $tables = DB::select("SELECT tablename FROM pg_tables WHERE schemaname = 'public' ORDER BY tablename");
        $snapshotTables = [];

        foreach ($tables as $table) {
            $tableName = (string) $table->tablename;

            if (preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $tableName) !== 1) {
                throw new \RuntimeException('A database table name is not supported by the snapshot format.');
            }

            $snapshotTables[$tableName] = DB::table($tableName)
                ->get()
                ->map(static fn (object $row): array => (array) $row)
                ->all();
        }

        $snapshot = json_encode([
            'version' => 1,
            'created_at' => now()->toIso8601String(),
            'tables' => $snapshotTables,
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return self::SNAPSHOT_HEADER.$snapshot;
    }

    private function restoreDatabaseSnapshot(string $snapshotContents): void
    {
        $payload = json_decode(
            substr($snapshotContents, strlen(self::SNAPSHOT_HEADER)),
            true,
            512,
            JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING,
        );

        if (! is_array($payload) || ($payload['version'] ?? null) !== 1 || ! is_array($payload['tables'] ?? null)) {
            throw new \RuntimeException('The encrypted database snapshot has an unsupported format.');
        }

        $currentTables = array_map(
            static fn (object $table): string => (string) $table->tablename,
            DB::select("SELECT tablename FROM pg_tables WHERE schemaname = 'public' ORDER BY tablename"),
        );
        $currentTableSet = array_fill_keys($currentTables, true);
        $snapshotTables = [];

        foreach ($payload['tables'] as $tableName => $rows) {
            if (! is_string($tableName)
                || preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $tableName) !== 1
                || ! isset($currentTableSet[$tableName])
                || ! is_array($rows)) {
                throw new \RuntimeException('The encrypted database snapshot contains an invalid table.');
            }

            $snapshotTables[$tableName] = $rows;
        }

        $orderedTables = $this->orderSnapshotTables(array_keys($snapshotTables));
        $quotedTables = array_map(fn (string $tableName): string => '"public".'.$this->quoteIdentifier($tableName), $currentTables);

        DB::transaction(function () use ($snapshotTables, $orderedTables, $quotedTables): void {
            if ($quotedTables !== []) {
                DB::statement('TRUNCATE TABLE '.implode(', ', $quotedTables).' RESTART IDENTITY CASCADE');
            }

            foreach ($orderedTables as $tableName) {
                foreach (array_chunk($snapshotTables[$tableName], 250) as $rows) {
                    if ($rows !== []) {
                        DB::table($tableName)->insert($rows);
                    }
                }
            }

            $sequenceColumns = DB::select(
                "SELECT table_name, column_name FROM information_schema.columns WHERE table_schema = 'public' AND (is_identity = 'YES' OR column_default LIKE 'nextval(%') ORDER BY table_name, ordinal_position",
            );

            foreach ($sequenceColumns as $sequenceColumn) {
                $tableName = (string) $sequenceColumn->table_name;
                $columnName = (string) $sequenceColumn->column_name;
                $sequence = DB::selectOne('SELECT pg_get_serial_sequence(?, ?) AS sequence', ['public.'.$tableName, $columnName]);

                if (! is_string($sequence?->sequence) || $sequence->sequence === '') {
                    continue;
                }

                $maximum = DB::table($tableName)->max($columnName);
                DB::selectOne('SELECT setval(?::regclass, ?, ?)', [$sequence->sequence, $maximum ?? 1, $maximum !== null]);
            }
        });
    }

    /** @param list<string> $tables
     * @return list<string>
     */
    private function orderSnapshotTables(array $tables): array
    {
        $tableSet = array_fill_keys($tables, true);
        $dependencies = array_fill_keys($tables, []);
        $foreignKeys = DB::select(
            "SELECT child.relname AS child_table, parent.relname AS parent_table FROM pg_constraint AS constraint_row JOIN pg_class AS child ON child.oid = constraint_row.conrelid JOIN pg_namespace AS child_schema ON child_schema.oid = child.relnamespace JOIN pg_class AS parent ON parent.oid = constraint_row.confrelid JOIN pg_namespace AS parent_schema ON parent_schema.oid = parent.relnamespace WHERE constraint_row.contype = 'f' AND child_schema.nspname = 'public' AND parent_schema.nspname = 'public'",
        );

        foreach ($foreignKeys as $foreignKey) {
            $childTable = (string) $foreignKey->child_table;
            $parentTable = (string) $foreignKey->parent_table;

            if (isset($tableSet[$childTable], $tableSet[$parentTable]) && $childTable !== $parentTable) {
                $dependencies[$childTable][] = $parentTable;
            }
        }

        $ordered = [];

        while ($dependencies !== []) {
            $remaining = array_fill_keys(array_keys($dependencies), true);
            $readyTables = [];

            foreach ($dependencies as $tableName => $parents) {
                if (array_intersect($parents, array_keys($remaining)) === []) {
                    $readyTables[] = $tableName;
                }
            }

            if ($readyTables === []) {
                throw new \RuntimeException('The database snapshot contains a circular foreign-key dependency.');
            }

            foreach ($readyTables as $tableName) {
                $ordered[] = $tableName;
                unset($dependencies[$tableName]);
            }
        }

        return $ordered;
    }

    private function quoteIdentifier(string $identifier): string
    {
        if (preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $identifier) !== 1) {
            throw new \RuntimeException('The database snapshot contains an invalid identifier.');
        }

        return '"'.$identifier.'"';
    }

    /** @param array{host: string, port: string, database: string, username: string, password: string, sslmode: string} $database */
    private function restoreLegacyDatabaseDump(string $backupContents, array $database, string $restorePath): void
    {
        if (file_put_contents($restorePath, $backupContents, LOCK_EX) === false) {
            throw new \RuntimeException('The temporary restore file could not be written.');
        }

        $isCustomArchive = str_starts_with($backupContents, 'PGDMP');
        $command = $isCustomArchive
            ? [
                $this->binary('pg_restore'),
                '--host='.$database['host'],
                '--port='.$database['port'],
                '--username='.$database['username'],
                '--no-password',
                '--dbname='.$database['database'],
                '--clean',
                '--if-exists',
                '--no-owner',
                '--no-privileges',
                '--single-transaction',
                '--exit-on-error',
                $restorePath,
            ]
            : [
                $this->binary('psql'),
                '--host='.$database['host'],
                '--port='.$database['port'],
                '--username='.$database['username'],
                '--no-password',
                '--dbname='.$database['database'],
                '--set=ON_ERROR_STOP=1',
                '--single-transaction',
                '--file='.$restorePath,
            ];

        $this->runPostgresCommand($command, $database, 600);
    }

    /** @return array{host: string, port: string, database: string, username: string, password: string, sslmode: string} */
    private function postgresConnection(): array
    {
        DB::purge('pgsql');
        $connection = DB::connection('pgsql');
        $connection->select('SELECT 1');
        $database = $connection->getConfig();
        abort_unless(is_array($database) && filled($database['database'] ?? null), 503, 'PostgreSQL is not configured.');

        return [
            'host' => (string) ($database['host'] ?? '127.0.0.1'),
            'port' => (string) ($database['port'] ?? '5432'),
            'database' => (string) $database['database'],
            'username' => (string) ($database['username'] ?? ''),
            'password' => (string) ($database['password'] ?? ''),
            'sslmode' => (string) ($database['sslmode'] ?? 'prefer'),
        ];
    }

    private function binary(string $name): string
    {
        $configuredPath = config('backup.'.$name.'_binary');
        abort_unless(is_string($configuredPath) && is_file($configuredPath), 503, 'PostgreSQL client tools are not available.');

        return $configuredPath;
    }

    /**
     * @param  list<string>  $arguments
     * @param  array{host: string, port: string, database: string, username: string, password: string, sslmode: string}  $database
     */
    private function runPostgresCommand(array $arguments, array $database, int $timeout): void
    {
        $environment = [
            'PGPASSWORD' => $database['password'],
            'PGSERVICE' => false,
            'PGSERVICEFILE' => false,
            'PGPASSFILE' => false,
            'PGOPTIONS' => false,
            'PGHOST' => false,
            'PGHOSTADDR' => false,
            'PGPORT' => false,
            'PGDATABASE' => false,
            'PGUSER' => false,
            'PGSSLMODE' => 'disable',
            'PGCLIENTENCODING' => false,
            'TEMP' => $this->backupDirectory(),
            'TMP' => $this->backupDirectory(),
            'TMPDIR' => $this->backupDirectory(),
        ];

        $process = new Process($arguments, base_path(), $environment);
        $process->setTimeout($timeout);

        try {
            $process->mustRun();
        } catch (Throwable $exception) {
            $details = $exception instanceof ProcessFailedException
                ? trim($exception->getProcess()->getErrorOutput().PHP_EOL.$exception->getProcess()->getOutput())
                : $exception->getMessage();
            $probeEnvironment = array_replace($environment, [
                'PGHOST' => $database['host'],
                'PGPORT' => $database['port'],
                'PGDATABASE' => $database['database'],
                'PGUSER' => $database['username'],
            ]);
            $probe = new Process([
                PHP_BINARY,
                '-r',
                'try { new PDO("pgsql:host=".getenv("PGHOST").";port=".getenv("PGPORT").";dbname=".getenv("PGDATABASE").";sslmode=disable", getenv("PGUSER"), getenv("PGPASSWORD")); echo "pdo:connected"; } catch (Throwable $exception) { echo "pdo:".$exception->getMessage(); exit(1); }',
            ], base_path(), $probeEnvironment);
            $probe->setTimeout(5);
            $probeResult = $probe->run() === 0
                ? trim($probe->getOutput())
                : trim($probe->getErrorOutput().PHP_EOL.$probe->getOutput());

            throw new \RuntimeException(($details !== '' ? $details : $exception->getMessage()).' ['.$probeResult.']', previous: $exception);
        }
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

    private function failureMessage(Throwable $exception, string $fallback): string
    {
        if (! app()->isLocal()) {
            return $fallback;
        }

        $details = $exception->getMessage();

        return $details !== '' ? $fallback.' '.$details : $fallback;
    }
}
