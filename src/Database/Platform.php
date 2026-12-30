<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Database;

interface Platform
{
    public function name(): string;

    public function supportsSchema(): bool;

    public function createSchemaSql(string $schema): ?string;

    /**
     * SQL create query for creating migration table.
    */
    public function createMigrationsTableSql(string $table): string;

    public function qualifiedTableName(string $schema, string $table): string;
}
