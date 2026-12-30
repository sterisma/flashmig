<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Migration;

use PDO;
use Sterisma\Flashmig\Database\Platform;
use Sterisma\Flashmig\Database\PlatformFactory;

/**
 * MigrationRepository only responsible for migrations table.
 * it cannot know what and how about migration directory, migration file, loader
 * or console command.
 * with this clear limitation, MigrationRepository stays clean, simple, and easy to test.
 * 
 * Responsibility of this class:
 * - 1. generate migrations table
 * - 2. checks all pending migrations are executed or not
 * - 3. store succeed migration
 * - 4. get executed migrations as list
 * 
 * this is how migration table should be generated:
 *      CREATE TABLE migrations (
 *          id BIGSERIAL PRIMARY KEY,
 *          version VARCHAR(255) NOT NULL UNIQUE,
 *          executed_at TIMESTAMP NOT NULL
 *      );
 */

class MigrationRepository
{
    public function __construct(
        protected PDO $pdo,
        protected Platform $platform,
        protected string $schema = 'flashmig',
        protected string $table = 'migrations'
    ) {
        $this->platform = PlatformFactory::create(
            $this->pdo
        );
    }

    /**
     * Generate migration table if not exists
     */
    public function createTable(): void
    {
        $schemaSql = $this->platform->createSchemaSql(
            $this->schema
        );

        if ($schemaSql !== null) {
            $this->pdo->exec(
                $schemaSql
            );
        }

        $table = $this->platform->qualifiedTableName(
            $this->schema,
            $this->table
        );


        $sql = $this->platform->createMigrationsTableSql(
            $table
        );

        $this->pdo->exec($sql);
    }

    /**
     * Return TRUE if migration has executed, otherwise FALSE.
     */
    public function hasExecuted(string $version): bool
    {
        $sql = sprintf(
            <<<SQL
            SELECT 1 FROM %s WHERE version = :version LIMIT 1
            SQL,
            $this->qualifiedTable()
        );

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute(
            [
                ':version' => $version
            ]
        );

        return (bool) $stmt->fetchColumn();
    }

    /**
     * Mark migration as executed
     */
    public function markExecuted(string $version, int $batch): void
    {
        $sql = sprintf(
            <<<SQL
            INSERT INTO %s (
                version,
                batch,
                executed_at
            )
            VALUES
            (
                :version,
                :batch,
                :executed_at
            )
            SQL,
            $this->qualifiedTable()
        );

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute(
            [
                ':version' => $version,
                ':batch' => $batch,
                ':executed_at' => date('Y-m-d H:i:s'),
            ]
        );
    }

    /**
     * Return all version of executed migrations
     * 
     * @return string[]
     */
    public function getExecutedVersions(): array
    {
        $sql = sprintf(
            <<<SQL
            SELECT version FROM %s 
            ORDER BY version ASC
            SQL,
            $this->qualifiedTable()
        );

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(
            PDO::FETCH_COLUMN
        );
    }

    /**
     * Return table name as platform has to be.
     */
    protected function qualifiedTable(): string
    {
        return $this->platform->qualifiedTableName(
            $this->schema,
            $this->table
        );
    }

    /**
     * Return table name as platform has to be.
     */
    public function table(): string
    {
        return $this->qualifiedTable();
    }

    /**
     * Return latest batch
     */
    public function latestBatch(): int
    {
        $sql = sprintf(
            'SELECT MAX(batch) FROM %s',
            $this->qualifiedTable()
        );

        $stmt = $this->pdo->query($sql);

        $batch = $stmt->fetchColumn();

        return $batch === null ? 0 : (int) $batch;
    }

    /**
     * Return next batch
     */
    public function nextBatch(): int
    {
        return $this->latestBatch() + 1;
    }

    /**
     * Return list of versions within same batch
    */
    public function getVersionsByBatch(int $batch): array
    {
        $sql = sprintf(
            'SELECT version FROM %s
            WHERE batch = :batch
            ORDER BY version DESC',
            $this->qualifiedTable()
        );

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':batch' => $batch
        ]);

        return $stmt->fetchAll(
            PDO::FETCH_COLUMN
        );
    }

    /**
     * Delete single migration by its version
    */
    public function removeVersion(string $version): void {
        $sql = sprintf(
            'DELETE FROM %s
            WHERE version = :version',
            $this->qualifiedTable()
        );

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':version' => $version
        ]);
    }
}
