<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Database;

use Override;

class SqlitePlatform implements Platform
{
    #[Override]
    public function name(): string
    {
        return 'sqlite';
    }

    #[Override]
    public function supportsSchema(): bool
    {
        return false;
    }

    #[Override]
    public function createSchemaSql(string $schema): ?string
    {
        return null;
    }

    #[Override]
    public function qualifiedTableName(string $schema, string $table): string
    {
        return $table;
    }

    #[Override]
    public function createMigrationsTableSql(string $table): string
    {
        return <<<SQL
        CREATE TABLE IF NOT EXISTS {$table} (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            version TEXT NOT NULL UNIQUE,
            batch INTEGER NOT NULL,
            executed_at TEXT NOT NULL 
        );
        SQL;
    }
}
