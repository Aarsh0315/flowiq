<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\DB;
use PDOException;

class DatabaseWrite
{
    public static function run(Closure $operation): mixed
    {
        // SQLite can immediately reject a deferred read transaction that tries to
        // become a writer. Back off after rollback so the competing writer can finish.
        return retry([10, 30, 90, 180], fn () => DB::transaction($operation), when: function ($error): bool {
            if (! $error instanceof PDOException || DB::connection()->getDriverName() !== 'sqlite') {
                return false;
            }

            $sqliteCode = (int) ($error->errorInfo[1] ?? 0) & 0xFF;

            return in_array($sqliteCode, [5, 6], true); // SQLITE_BUSY and SQLITE_LOCKED.
        });
    }
}
