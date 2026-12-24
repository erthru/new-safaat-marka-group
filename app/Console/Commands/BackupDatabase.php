<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use PDO;
use PDOException;
use RuntimeException;
use Throwable;

#[Signature('db:backup {--force : Run outside the production environment}')]
#[Description('Dump the MySQL database and upload it to S3 as a single, overwritten file')]
class BackupDatabase extends Command
{
    private const DISK = 'natanetwork';

    private const PATH = 'database-backups/database.sql.gz';

    private const ROWS_PER_INSERT = 100;

    public function handle(): int
    {
        if (! app()->isProduction() && ! $this->option('force')) {
            $this->warn('Database backups only run in production. Use --force to run anyway.');

            return self::SUCCESS;
        }

        $connection = config('database.connections.'.config('database.default'));

        if (($connection['driver'] ?? null) !== 'mysql') {
            $this->error('Database backup only supports the mysql driver.');

            return self::FAILURE;
        }

        $disk = self::DISK;
        $path = self::PATH;

        $directory = storage_path('app/private/db-backup');
        $dumpPath = $directory.'/database.sql';
        $gzipPath = $directory.'/database.sql.gz';

        File::ensureDirectoryExists($directory);
        File::delete([$dumpPath, $gzipPath]);

        $startedAt = now();

        try {
            $this->dump($dumpPath);

            if (! is_file($dumpPath) || filesize($dumpPath) === 0) {
                throw new RuntimeException('The database dump produced an empty file.');
            }

            $this->compress($dumpPath, $gzipPath);

            $stream = fopen($gzipPath, 'rb');
            $uploaded = $stream !== false && Storage::disk($disk)->put($path, $stream);

            if (is_resource($stream)) {
                fclose($stream);
            }

            if (! $uploaded) {
                throw new RuntimeException("Failed to upload the dump to the [{$disk}] disk at [{$path}].");
            }

            $size = (int) filesize($gzipPath);

            Log::info('Database backup uploaded.', [
                'disk' => $disk,
                'path' => $path,
                'bytes' => $size,
                'seconds' => $startedAt->diffInSeconds(now()),
            ]);

            $this->info("Database backup uploaded to [{$disk}:{$path}] (".number_format($size / 1024, 1).' KB).');

            return self::SUCCESS;
        } catch (Throwable $exception) {
            Log::error('Database backup failed.', [
                'disk' => $disk,
                'path' => $path,
                'message' => $exception->getMessage(),
            ]);

            $this->error('Database backup failed: '.$exception->getMessage());

            return self::FAILURE;
        } finally {
            File::delete([$dumpPath, $gzipPath]);
        }
    }

    /**
     * Dump the schema and data using PDO so the backup works on shared hosting
     * where proc_open (and therefore mysqldump via Symfony Process) is disabled.
     */
    private function dump(string $dumpPath): void
    {
        $connection = DB::connection();
        $pdo = $connection->getPdo();

        $handle = fopen($dumpPath, 'wb');

        if ($handle === false) {
            throw new RuntimeException('Unable to open the database dump for writing.');
        }

        try {
            $this->writeHeader($handle);

            $pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
            $pdo->exec('START TRANSACTION WITH CONSISTENT SNAPSHOT');

            [$tables, $views] = $this->objects($pdo);

            foreach ($tables as $table) {
                $this->writeTable($pdo, $handle, $table);
            }

            foreach ($views as $view) {
                $this->writeView($pdo, $handle, $view);
            }

            $this->writeTriggers($pdo, $handle);
            $this->writeRoutines($pdo, $handle, $connection->getDatabaseName());
            $this->writeEvents($pdo, $handle);

            $pdo->exec('COMMIT');

            $this->writeFooter($handle);
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        } finally {
            fclose($handle);
        }
    }

    /**
     * @return array{0: array<int, string>, 1: array<int, string>}
     */
    private function objects(PDO $pdo): array
    {
        $tables = [];
        $views = [];

        foreach ($pdo->query('SHOW FULL TABLES')->fetchAll(PDO::FETCH_NUM) as $row) {
            if (($row[1] ?? null) === 'VIEW') {
                $views[] = (string) $row[0];
            } else {
                $tables[] = (string) $row[0];
            }
        }

        return [$tables, $views];
    }

    /**
     * @param  resource  $handle
     */
    private function writeTable(PDO $pdo, $handle, string $table): void
    {
        $quoted = $this->quoteIdentifier($table);
        $create = $pdo->query('SHOW CREATE TABLE '.$quoted)->fetch(PDO::FETCH_NUM);

        $this->write($handle, "\n--\n-- Table structure for table {$quoted}\n--\n\n");
        $this->write($handle, 'DROP TABLE IF EXISTS '.$quoted.";\n");
        $this->write($handle, $create[1].";\n");

        $this->writeTableData($pdo, $handle, $table);
    }

    /**
     * @param  resource  $handle
     */
    private function writeTableData(PDO $pdo, $handle, string $table): void
    {
        $quoted = $this->quoteIdentifier($table);

        $attribute = $this->bufferedQueryAttribute();

        $pdo->setAttribute($attribute, false);

        try {
            $statement = $pdo->query('SELECT * FROM '.$quoted);

            $prefix = null;
            $rows = [];

            while (($row = $statement->fetch(PDO::FETCH_ASSOC)) !== false) {
                if ($prefix === null) {
                    $columns = array_map([$this, 'quoteIdentifier'], array_keys($row));

                    $prefix = 'INSERT INTO '.$quoted.' ('.implode(', ', $columns).') VALUES';
                    $this->write($handle, "\n--\n-- Dumping data for table {$quoted}\n--\n\n");
                }

                $rows[] = '('.implode(', ', array_map(
                    fn (mixed $value): string => $this->quoteValue($pdo, $value),
                    $row,
                )).')';

                if (count($rows) >= self::ROWS_PER_INSERT) {
                    $this->write($handle, $prefix."\n".implode(",\n", $rows).";\n");
                    $rows = [];
                }
            }

            if ($rows !== []) {
                $this->write($handle, $prefix."\n".implode(",\n", $rows).";\n");
            }

            $statement->closeCursor();
        } finally {
            $pdo->setAttribute($attribute, true);
        }
    }

    /**
     * @param  resource  $handle
     */
    private function writeView(PDO $pdo, $handle, string $view): void
    {
        $quoted = $this->quoteIdentifier($view);

        try {
            $row = $pdo->query('SHOW CREATE VIEW '.$quoted)->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException) {
            return;
        }

        $create = $row['Create View'] ?? null;

        if ($create === null) {
            return;
        }

        $this->write($handle, "\n--\n-- View structure for {$quoted}\n--\n\n");
        $this->write($handle, 'DROP VIEW IF EXISTS '.$quoted.";\n");
        $this->write($handle, $create.";\n");
    }

    /**
     * @param  resource  $handle
     */
    private function writeTriggers(PDO $pdo, $handle): void
    {
        try {
            $triggers = $pdo->query('SHOW TRIGGERS')->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException) {
            return;
        }

        foreach ($triggers as $trigger) {
            $quoted = $this->quoteIdentifier((string) $trigger['Trigger']);

            try {
                $row = $pdo->query('SHOW CREATE TRIGGER '.$quoted)->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException) {
                continue;
            }

            $create = $row['SQL Original Statement'] ?? null;

            if ($create === null) {
                continue;
            }

            $this->write($handle, "\n--\n-- Trigger {$quoted}\n--\n\n");
            $this->write($handle, 'DROP TRIGGER IF EXISTS '.$quoted.";\n");
            $this->writeDelimited($handle, $create);
        }
    }

    /**
     * @param  resource  $handle
     */
    private function writeRoutines(PDO $pdo, $handle, string $database): void
    {
        foreach (['PROCEDURE', 'FUNCTION'] as $type) {
            try {
                $statement = $pdo->prepare("SHOW {$type} STATUS WHERE Db = ?");
                $statement->execute([$database]);
                $routines = $statement->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException) {
                continue;
            }

            foreach ($routines as $routine) {
                $quoted = $this->quoteIdentifier((string) $routine['Name']);

                try {
                    $row = $pdo->query("SHOW CREATE {$type} ".$quoted)->fetch(PDO::FETCH_ASSOC);
                } catch (PDOException) {
                    continue;
                }

                $create = $row['Create '.ucfirst(strtolower($type))] ?? null;

                if ($create === null) {
                    continue;
                }

                $this->write($handle, "\n--\n-- Routine {$quoted}\n--\n\n");
                $this->write($handle, "DROP {$type} IF EXISTS ".$quoted.";\n");
                $this->writeDelimited($handle, $create);
            }
        }
    }

    /**
     * @param  resource  $handle
     */
    private function writeEvents(PDO $pdo, $handle): void
    {
        try {
            $events = $pdo->query('SHOW EVENTS')->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException) {
            return;
        }

        foreach ($events as $event) {
            $quoted = $this->quoteIdentifier((string) $event['Name']);

            try {
                $row = $pdo->query('SHOW CREATE EVENT '.$quoted)->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException) {
                continue;
            }

            $create = $row['Create Event'] ?? null;

            if ($create === null) {
                continue;
            }

            $this->write($handle, "\n--\n-- Event {$quoted}\n--\n\n");
            $this->write($handle, 'DROP EVENT IF EXISTS '.$quoted.";\n");
            $this->writeDelimited($handle, $create);
        }
    }

    /**
     * @param  resource  $handle
     */
    private function writeHeader($handle): void
    {
        $this->write($handle, "-- MySQL database dump generated by db:backup\n");
        $this->write($handle, '-- Generated at '.now()->toDateTimeString()."\n\n");
        $this->write($handle, "SET NAMES utf8mb4;\n");
        $this->write($handle, "SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;\n");
        $this->write($handle, "SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;\n");
        $this->write($handle, "SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n");
        $this->write($handle, "SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0;\n\n");
    }

    /**
     * @param  resource  $handle
     */
    private function writeFooter($handle): void
    {
        $this->write($handle, "\nSET SQL_MODE=@OLD_SQL_MODE;\n");
        $this->write($handle, "SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;\n");
        $this->write($handle, "SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;\n");
        $this->write($handle, "SET SQL_NOTES=@OLD_SQL_NOTES;\n");
    }

    /**
     * @param  resource  $handle
     */
    private function writeDelimited($handle, string $statement): void
    {
        $this->write($handle, "DELIMITER ;;\n".$statement.";;\nDELIMITER ;\n");
    }

    private function quoteIdentifier(string $identifier): string
    {
        return '`'.str_replace('`', '``', $identifier).'`';
    }

    private function bufferedQueryAttribute(): int
    {
        if (defined('Pdo\Mysql::ATTR_USE_BUFFERED_QUERY')) {
            return (int) constant('Pdo\Mysql::ATTR_USE_BUFFERED_QUERY');
        }

        return PDO::MYSQL_ATTR_USE_BUFFERED_QUERY;
    }

    private function quoteValue(PDO $pdo, mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }

        return $pdo->quote((string) $value);
    }

    /**
     * @param  resource  $handle
     */
    private function write($handle, string $contents): void
    {
        if (fwrite($handle, $contents) === false) {
            throw new RuntimeException('Unable to write to the database dump.');
        }
    }

    private function compress(string $source, string $destination): void
    {
        $input = fopen($source, 'rb');
        $output = gzopen($destination, 'wb9');

        if ($input === false || $output === false) {
            throw new RuntimeException('Unable to open the database dump for compression.');
        }

        try {
            stream_copy_to_stream($input, $output);
        } finally {
            fclose($input);
            gzclose($output);
        }
    }
}
