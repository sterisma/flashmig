<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Seeder;

use PDO;

class SeederRepository
{
    public function __construct(
        protected PDO $pdo,
        protected string $table = 'flashmig_seeders'
    ) {}

    public function ensureTable(): void
    {
        $driver = (string) $this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME);

        if ($driver === 'pgsql') {
            $sql = sprintf(
                'CREATE TABLE IF NOT EXISTS %s (
                    version VARCHAR(255) PRIMARY KEY,
                    executed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
                )',
                $this->table
            );
        } elseif ($driver === 'sqlite') {
            $sql = sprintf(
                'CREATE TABLE IF NOT EXISTS %s (
                    version TEXT PRIMARY KEY,
                    executed_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
                )',
                $this->table
            );
        } else {
            // MySQL / MariaDB
            $sql = sprintf(
                'CREATE TABLE IF NOT EXISTS %s (
                    version VARCHAR(255) NOT NULL PRIMARY KEY,
                    executed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
                )',
                $this->table
            );
        }

        $this->pdo->exec($sql);
    }

    /**
     * @return array<string, true> Map [version => true] untuk lookup O(1)
     */
    public function getExecutedVersions(): array
    {
        $this->ensureTable();

        $stmt = $this->pdo->query(
            sprintf('SELECT version FROM %s', $this->table)
        );

        $versions = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $map = [];

        foreach ($versions as $version) {
            $map[(string) $version] = true;
        }

        return $map;
    }

    public function markAsExecuted(string $version): void
    {
        $this->ensureTable();

        $stmt = $this->pdo->prepare(
            sprintf(
                'INSERT INTO %s (version) VALUES (:version)',
                $this->table
            )
        );

        $stmt->execute([
            'version' => $version,
        ]);
    }

    public function isExecuted(string $version): bool
    {
        $this->ensureTable();

        $stmt = $this->pdo->prepare(
            sprintf(
                'SELECT 1 FROM %s WHERE version = :version LIMIT 1',
                $this->table
            )
        );

        $stmt->execute([
            'version' => $version,
        ]);

        return $stmt->fetchColumn() !== false;
    }
}