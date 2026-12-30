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
        protected string $directory
    ) {}

    /**
     * Execute all seeders
     * 
     * @return SeederDefinition[]
     */
    public function seed(): array
    {
        $seeders = $this->loader->load(
            $this->directory
        );

        foreach ($seeders as $seeder) {
            $this->runner->run(
                $seeder
            );
        }

        return $seeders;
    }

    /**
     * Run specific seeder by its version.
     */
    public function run(string $version): SeederDefinition
    {
        $definition = $this->loader
            ->findByVersion(
                $this->directory,
                $version
            );

        $this->runner->run(
            $definition
        );

        return $definition;
    }
}
