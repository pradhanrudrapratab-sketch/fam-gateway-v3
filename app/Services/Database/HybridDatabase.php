<?php

namespace App\Services\Database;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Phase 1 hybrid database foundation.
 *
 * Supabase/PostgreSQL is the source of truth. SQLite is a local read cache.
 * Business code should use this service for new hybrid reads/writes instead
 * of talking directly to the default DB connection.
 */
class HybridDatabase
{
    public function local(): ConnectionInterface
    {
        return DB::connection('sqlite');
    }

    public function cloud(): ConnectionInterface
    {
        return DB::connection('supabase');
    }

    public function read(string $table, array|string $columns = ['*']): Builder
    {
        return $this->local()->table($table)->select($columns);
    }

    /**
     * Execute a write against Supabase only, then refresh that table into SQLite.
     * The callback receives the Supabase query builder/connection and should
     * return the write result.
     */
    public function write(string $table, callable $operation): mixed
    {
        $result = $this->cloud()->transaction(function () use ($operation) {
            return $operation($this->cloud());
        });

        $this->syncTable($table);

        return $result;
    }

    public function insert(string $table, array $values): bool
    {
        return (bool) $this->write($table, fn (ConnectionInterface $db) =>
            $db->table($table)->insert($values)
        );
    }

    public function update(string $table, array $where, array $values): int
    {
        return (int) $this->write($table, fn (ConnectionInterface $db) =>
            $this->applyWhere($db->table($table), $where)->update($values)
        );
    }

    public function delete(string $table, array $where): int
    {
        return (int) $this->write($table, fn (ConnectionInterface $db) =>
            $this->applyWhere($db->table($table), $where)->delete()
        );
    }

    /**
     * Full table pull from Supabase to SQLite. Intended for cache warming,
     * recovery, deploys and explicit reconciliation—not every request.
     */
    public function syncTable(string $table, int $chunkSize = 500): int
    {
        $cloud = $this->cloud();
        $local = $this->local();

        if (!preg_match('/^[A-Za-z0-9_]+$/', $table)) {
            throw new RuntimeException('Invalid table name.');
        }

        $count = 0;

        $local->transaction(function () use ($cloud, $local, $table, $chunkSize, &$count) {
            $local->statement('PRAGMA foreign_keys = OFF');
            $local->table($table)->delete();

            $cloud->table($table)
                ->orderByRaw('1')
                ->chunk($chunkSize, function ($rows) use ($local, $table, &$count) {
                    $payload = array_map(
                        static fn ($row) => (array) $row,
                        $rows->all()
                    );

                    if ($payload !== []) {
                        $local->table($table)->insert($payload);
                        $count += count($payload);
                    }
                });

            $local->statement('PRAGMA foreign_keys = ON');
        });

        Log::info('Hybrid DB table synchronized.', [
            'table' => $table,
            'rows' => $count,
        ]);

        return $count;
    }

    /**
     * Sync application tables. Framework bookkeeping tables are intentionally
     * excluded because sessions/cache/jobs may be runtime-local in this phase.
     */
    public function syncAll(array $tables = []): array
    {
        if ($tables === []) {
            $tables = $this->applicationTables();
        }

        $result = [];
        foreach ($tables as $table) {
            try {
                $result[$table] = $this->syncTable($table);
            } catch (\Throwable $e) {
                Log::error('Hybrid DB table sync failed.', [
                    'table' => $table,
                    'error' => $e->getMessage(),
                ]);
                $result[$table] = false;
            }
        }

        return $result;
    }

    public function applicationTables(): array
    {
        $tables = $this->cloud()->select(
            "select tablename from pg_tables where schemaname = 'public' order by tablename"
        );

        $excluded = [
            'migrations',
            'cache',
            'cache_locks',
            'jobs',
            'job_batches',
            'failed_jobs',
            'sessions',
            'personal_access_tokens',
        ];

        return collect($tables)
            ->pluck('tablename')
            ->reject(fn (string $table) => in_array($table, $excluded, true))
            ->values()
            ->all();
    }

    private function applyWhere(Builder $query, array $where): Builder
    {
        foreach ($where as $column => $value) {
            if (is_array($value)) {
                $query->whereIn($column, $value);
            } else {
                $query->where($column, $value);
            }
        }

        return $query;
    }
}
