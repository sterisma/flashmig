<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Database;

use Override;

class MySqlPlatform implements Platform {
    #[Override]
    public function name(): string
    {
        return 'mysql';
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
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            version VARCHAR(255) NOT NULL UNIQUE,
            batch INT NOT NULL,
            executed_at TIMESTAMP NOT NULL 
        );
        SQL;
    }
}