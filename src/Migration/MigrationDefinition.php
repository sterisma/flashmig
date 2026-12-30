<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Migration;

final class MigrationDefinition
{
    public function __construct(
        protected string $version,
        protected string $filepath,
        protected Migration $migration
    ) {}

    /**
     * Return migration version
     * 
     * eg: 202612050001_create_users_table
     */
    public function version(): string
    {
        return $this->version;
    }

    /**
     * Return path to migration file
     */
    public function filepath(): string
    {
        return $this->filepath;
    }

    /**
     * Return migration instance
     */
    public function migration(): Migration
    {
        return $this->migration;
    }
}
