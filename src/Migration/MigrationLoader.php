<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Migration;

use RuntimeException;
use Sterisma\Flashmig\Migration\MigrationDefinition;

/**
 * MigrationLoader only responsible for reading migration file 
 * and return its content as MigrationDefinition instance.
 * 
 * this class is NOT responsible for:
 * - execute migration
 * - checking into database
 * - retrieving executed status
 * - sort migrations
 */

class MigrationLoader
{
    protected const FILE_PATTERN = '/^\d{8}_\d{4}_[a-z0-9_]+$/';
    /**
     * Load all migration files from a directory.
     * 
     * @return MigrationDefinition[]
     */
    public function load(string $directory): array
    {
        if (! is_dir($directory)) {
            throw new RuntimeException(
                sprintf(
                    'Migration directory [%s] does not exists.',
                    $directory
                )
            );
        }

        $files = glob(
            rtrim($directory, DIRECTORY_SEPARATOR)
                . DIRECTORY_SEPARATOR
                . '*.php'
        );

        sort($files);

        $definitions = [];

        foreach ($files as $file) {
            $definitions[] = $this->loadFile(
                $file
            );
        }

        return $definitions;
    }

    /**
     * Load a single migration file
     */
    public function loadFile(string $filepath): MigrationDefinition
    {
        // validate version
        $version = $this->extractVersion($filepath);

        $this->validateVersion($version);

        $migration = require $filepath;

        if (! $migration instanceof Migration) {
            throw new RuntimeException(
                sprintf(
                    'Migration file [%s] must return instance of %s.',
                    $filepath,
                    Migration::class
                )
            );
        }

        return new MigrationDefinition(
            version: $this->extractVersion($filepath),
            filepath: $filepath,
            migration: $migration
        );
    }

    /**
     * Extract version from migration file
     */
    protected function extractVersion(string $filepath): string
    {
        return pathinfo(
            $filepath,
            PATHINFO_FILENAME
        );
    }

    protected function validateVersion(string $version): void
    {
        if (! preg_match(
            self::FILE_PATTERN,
            $version
        )) {
            throw new RuntimeException(
                sprintf(
                    'Invalid migration filename [%s]. Expected format [YYYYYMMDD_NNNN_description].',
                    $version
                )
            );
        }
    }

    /**
     * Return MigrationDefinition by its version within a migration directory
    */
    public function findByVersion(string $directory, string $version): MigrationDefinition
    {
        foreach ($this->load($directory) as $definition) {
            if (
                $definition->version() === $version
            ) {
                return $definition;
            }
        }

        throw new RuntimeException(
            sprintf(
                'Migration [%s] not found.',
                $version
            )
        );
    }
}
