<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Database;

use Override;

class SqlServerPlatform implements Platform
{
    #[Override]
    public function name(): string
    {
        return 'sqlsrv';
    }

    #[Override]
    public function supportsSchema(): bool
    {
        return true;
    }

    #[Override]
    public function createSchemaSql(string $schema): ?string
    {
        return sprintf(
            "
            IF NOT EXISTS (
                SELECT * 
                FROM sys.schemas
                WHERE name = '%s'
            )
            EXEC('CREATE SCHEMA %s')
            ",
            $schema,
            $schema
        );
    }

    #[Override]
    public function qualifiedTableName(string $schema, string $table): string
    {
        return "{$schema}.{$table}";
    }

    #[Override]
    public function createMigrationsTableSql(string $table): string
    {
        return <<<SQL
        IF NOT EXISTS (
            SELECT * 
            FROM sys.tables 
            WHERE name = '{$table}'
        )
        BEGIN
            CREATE TABLE {$table} (
                id BIGINT IDENTITY(1,1) PRIMARY KEY,
                version NVARCHAR(255) NOT NULL UNIQUE,
                batch INT NOT NULL,
                executed_at DATETIME NOT NULL
            )
        END
        SQL;
    }
}
