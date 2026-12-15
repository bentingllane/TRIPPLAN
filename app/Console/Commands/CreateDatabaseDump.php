<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Symfony\Component\Process\Process;
use Throwable;

#[Signature('app:create-database-dump {outputPath : Private temporary path for the database archive}')]
#[Description('Create a PostgreSQL archive for the private backup workflow')]
class CreateDatabaseDump extends Command
{
    public function handle(): int
    {
        $outputPath = (string) $this->argument('outputPath');
        $backupDirectory = realpath(storage_path('app/private/backups'));
        $outputDirectory = realpath(dirname($outputPath));

        if (! $backupDirectory || $outputDirectory !== $backupDirectory || preg_match('/^dump_[a-f0-9]{24}\.tmp$/', basename($outputPath)) !== 1) {
            $this->error('The temporary database archive path is invalid.');

            return self::FAILURE;
        }

        $database = config('database.connections.pgsql');

        if (! is_array($database) || ! filled($database['database'] ?? null)) {
            $this->error('PostgreSQL is not configured.');

            return self::FAILURE;
        }

        $process = new Process([
            (string) config('backup.pg_dump_binary'),
            '--host='.(string) ($database['host'] ?? '127.0.0.1'),
            '--port='.(string) ($database['port'] ?? '5432'),
            '--username='.(string) ($database['username'] ?? ''),
            '--no-password',
            '--no-owner',
            '--no-privileges',
            '--format=custom',
            (string) $database['database'],
        ], base_path(), ['PGPASSWORD' => (string) ($database['password'] ?? '')]);
        $process->setTimeout(300);

        try {
            $process->mustRun();

            if (file_put_contents($outputPath, $process->getOutput(), LOCK_EX) === false) {
                throw new \RuntimeException('The database archive could not be written to private storage.');
            }
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        if (! is_file($outputPath) || filesize($outputPath) === 0) {
            $this->error('PostgreSQL did not produce a database archive.');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
