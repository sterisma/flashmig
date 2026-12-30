<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Seeder;

use RuntimeException;
use Sterisma\Flashmig\Seeder\SeederDefinition;

class SeederLoader
{
    protected const FILE_PATTERN = '/^\d{8}_\d{4}_[a-z0-9_]+$/';

    /**
     * Load seluruh seeder dari directory.
     *
     * @return SeederDefinition[]
     */
    public function load(
        string $directory
    ): array {
        if (! is_dir($directory)) {
            throw new RuntimeException(
                sprintf(
                    'Seeder directory [%s] does not exist.',
                    $directory
                )
            );
        }

        $files = glob(
            rtrim(
                $directory,
                DIRECTORY_SEPARATOR
            )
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
     * Mencari seeder berdasarkan version.
     */
    public function findByVersion(
        string $directory,
        string $version
    ): SeederDefinition {
        foreach (
            $this->load($directory)
            as $definition
        ) {
            if (
                $definition->version()
                === $version
            ) {
                return $definition;
            }
        }

        throw new RuntimeException(
            sprintf(
                'Seeder [%s] not found.',
                $version
            )
        );
    }

    /**
     * Load satu file seeder.
     */
    protected function loadFile(
        string $filepath
    ): SeederDefinition {
        $version = $this->extractVersion(
            $filepath
        );

        $this->validateVersion(
            $version
        );

        $seeder = require $filepath;

        if (
            ! $seeder instanceof Seeder
        ) {
            throw new RuntimeException(
                sprintf(
                    'Seeder file [%s] must return an instance of %s.',
                    $filepath,
                    Seeder::class
                )
            );
        }

        return new SeederDefinition(
            version: $version,
            filepath: $filepath,
            seeder: $seeder
        );
    }

    /**
     * Extract version dari nama file.
     */
    protected function extractVersion(
        string $filepath
    ): string {
        return pathinfo(
            $filepath,
            PATHINFO_FILENAME
        );
    }

    /**
     * Validasi nama file seeder.
     */
    protected function validateVersion(
        string $version
    ): void {
        if (
            ! preg_match(
                self::FILE_PATTERN,
                $version
            )
        ) {
            throw new RuntimeException(
                sprintf(
                    'Invalid seeder filename [%s]. Expected format [YYYYMMDD_NNNN_description].',
                    $version
                )
            );
        }
    }
}