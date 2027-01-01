<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Seeder;

use Sterisma\Flashmig\Seeder\SeederLoader;
use Sterisma\Flashmig\Seeder\SeederRunner;

class SeederManager
{
    public function __construct(
        protected SeederLoader $loader,
        protected SeederRunner $runner,
        protected SeederRepository $repository,
        protected string $directory
    ) {}

    /**
     * Execute only pending seeders.
     * 
     * @return SeederDefinition[]
     */
    public function seed(): array
    {
        $seeders = $this->loader->load($this->directory);

        $executed = $this->repository->getExecutedVersions();

        $pending = [];

        foreach ($seeders as $seeder) {
            if (isset($executed[$seeder->version()])) {
                continue;
            }

            $this->runner->run($seeder);

            $this->repository->markAsExecuted($seeder->version());

            $pending[] = $seeder;
        }

        return $pending;
    }

    /**
     * Run specific seeder by its version.
     */
    public function run(string $version): SeederDefinition
    {
        $definition = $this->loader->findByVersion(
            $this->directory,
            $version
        );

        $this->runner->run($definition);
        $this->repository->markAsExecuted($definition->version());

        return $definition;
    }
}
