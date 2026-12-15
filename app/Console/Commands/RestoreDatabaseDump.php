<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Symfony\Component\Process\Process;
use Throwable;

#[Signature('app:restore-database-dump {inputPath : Private temporary path to the decrypted archive}')]
#[Description('Restore a PostgreSQL archive for the private backup workflow')]
class RestoreDatabaseDump extends Command
{
    public function handle(): int
    {
        $inputPath = (string) $this->argument('inputPath');
        $backupDirectory = realpath(storage_path('app/private/backups'));
        $inputDirectory = realpath(dirname($inputPath));

        if (! $backupDirectory || $inputDirectory !== $backupDirectory || preg_match('/^restore_[a-f0-9]{24}\.tmp$/', basename($inputPath)) !== 1 || ! is_file($inputPath)) {
            $this->error('The temporary database archive path is invalid.');

            return self::FAILURE;
        }

        $database = config('database.connections.pgsql');

        if (! is_array($database) || ! filled($database['database'] ?? null)) {
            $this->error('PostgreSQL is not configured.');

            return self::FAILURE;
        }

        $isCustomArchive = file_get_contents($inputPath, false, null, 0, 5) === 'PGDMP';
        $command = $isCustomArchive
            ? [
                (string) config('backup.pg_restore_binary'),
                '--host='.(string) ($database['host'] ?? '127.0.0.1'),
                '--port='.(string) ($database['port'] ?? '5432'),
                '--username='.(string) ($database['username'] ?? ''),
                '--no-password',
                '--dbname='.(string) $database['database'],
                '--clean',
                '--if-exists',
                '--no-owner',
                '--no-privileges',
                '--single-transaction',
                '--exit-on-error',
                $inputPath,
            ]
            : [
                (string) config('backup.psql_binary'),
                '--host='.(string) ($database['host'] ?? '127.0.0.1'),
                '--port='.(string) ($database['port'] ?? '5432'),
                '--username='.(string) ($database['username'] ?? ''),
                '--no-password',
                '--dbname='.(string) $database['database'],
                '--set=ON_ERROR_STOP=1',
                '--single-transaction',
                '--file='.$inputPath,
            ];
        $process = new Process($command, base_path(), ['PGPASSWORD' => (string) ($database['password'] ?? '')]);
        $process->setTimeout(600);

        try {
            $process->mustRun();
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
