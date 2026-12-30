<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Database;

use Override;

class PostgreSqlPlatform implements Platform
{
    #[Override]
    public function name(): string
    {
        return 'pgsql';
    }

    #[Override]
    public function supportsSchema(): bool
    {
        return true;
    }

    #[Override]
    public function createSchemaSql(string $schema): ?string
    {
        return <<<SQL
        CREATE SCHEMA IF NOT EXISTS {$schema}
        SQL;
    }

    #[Override]
    public function qualifiedTableName(string $schema, string $table): string
    {
        return sprintf(
            '%s.%s',
            $schema,
            $table
        );
    }

    #[Override]
    public function createMigrationsTableSql(string $table): string
    {
        return <<<SQL
        CREATE TABLE IF NOT EXISTS {$table} (
            id BIGSERIAL PRIMARY KEY,
            version VARCHAR(255) NOT NULL UNIQUE,
            batch INTEGER NOT NULL,
            executed_at TIMESTAMP NOT NULL
        );
        SQL;
    }
}
