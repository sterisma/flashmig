<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Migration;

use RuntimeException;
use Sterisma\Flashmig\Migration\MigrationDefinition;
use Sterisma\Flashmig\Migration\MigrationLoader;
use Sterisma\Flashmig\Migration\MigrationRepository;
use Sterisma\Flashmig\Migration\MigrationRunner;
use Sterisma\Flashmig\Migration\MigrationStatus;

class MigrationManager
{
    public function __construct(
        protected MigrationRepository $repository,
        protected MigrationLoader $loader,
        protected MigrationRunner $runner,
        protected string $directory
    ) {}

    /**
     * Return pending migrations.
     */
    public function pending(): array
    {
        $executedVersions = array_flip(
            $this->repository->getExecutedVersions()
        );

        $pending = [];

        foreach ($this->loader->load($this->directory) as $definition) {
            if (isset(
                $executedVersions[$definition->version()]
            )) {
                continue;
            }

            $pending[] = $definition;
        }

        return $pending;
    }

    /**
     * Save latest pending migrations.
     */
    public function migrate(): array
    {
        $this->repository->createTable();

        $pending = $this->pending();

        if (empty($pending)) {
            return [];
        }

        $executed = [];

        $batch = $this->repository->nextBatch();

        foreach ($pending as $definition) {
            $this->runner->migrate(
                $definition,
                $batch
            );

            $executed[] = $definition;
        }

        return $executed;
    }

    /**
     * Rollback latest migration.
     */
    public function rollback(): array
    {
        $batch = $this->repository->latestBatch();

        if ($batch === 0) {
            return [];
        }

        $rolledBack = [];

        $versions = $this->repository->getVersionsByBatch($batch);

        foreach ($versions as $version) {
            $definition = $this->loader->findByVersion(
                $this->directory,
                $version
            );

            $this->runner->rollback($definition);

            $rolledBack[] = $definition;
        }

        return $rolledBack;
    }

    /**
     * Rollback all migration batch.
     */
    public function rollbackAll(): array
    {
        $rolledBack = [];

        while (
            $this->repository->latestBatch() > 0
        ) {
            $batch = $this->rollback();

            $rolledBack = array_merge(
                $rolledBack,
                $batch
            );
        }

        return $rolledBack;
    }

    /**
     * Show all migrations.
     */
    public function status(): array
    {
        $definitions = $this->loader->load($this->directory);

        $executed = array_flip(
            $this->repository->getExecutedVersions()
        );

        $result = [];

        foreach ($definitions as $definition) {
            $result[] = new MigrationStatus(
                version: $definition->version(),
                executed: isset(
                    $executed[$definition->version()]
                )
            );
        }

        return $result;
    }

    /**
     * Rollback all migrations, after that re-migrate.
     */
    public function fresh(): array
    {
        $this->rollbackAll();

        return $this->migrate();
    }

    /**
     * Migrate specific migration.
     */
    public function up(string $version): MigrationDefinition
    {
        $definition = $this->loader->findByVersion(
            $this->directory,
            $version
        );

        if ($this->repository->hasExecuted($version)) {
            throw new RuntimeException(
                sprintf(
                    'Migration [%s] has already been executed.',
                    $version
                )
            );
        }

        $batch = $this->repository->nextBatch();

        $this->runner->migrate(
            $definition,
            $batch
        );

        return $definition;
    }

    /**
     * Rollback specific migration.
     */
    public function down(string $version): MigrationDefinition
    {
        $definition = $this->loader->findByVersion(
            $this->directory,
            $version
        );

        if (! $this->repository->hasExecuted($version)) {
            throw new RuntimeException(
                sprintf(
                    'Migration [%s] has not been executed.',
                    $version
                )
            );
        }

        $this->runner->rollback($definition);

        return $definition;
    }
}
