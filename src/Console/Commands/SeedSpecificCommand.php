<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console\Commands;

use RuntimeException;
use Sterisma\Flashmig\Console\Command;
use Sterisma\Flashmig\Seeder\SeederManager;

class SeedSpecificCommand implements Command
{
    public function __construct(
        protected SeederManager $manager
    ) {}

    public function execute(
        array $arguments
    ): int {
        $version = $arguments[0] ?? null;

        if ($version === null || $version === '') {
            throw new RuntimeException(
                'Seeder version is required.'
            );
        }

        $seeder = $this->manager->run($version);

        echo sprintf(
            "[OK] %s\nDone.\n",
            $seeder->version()
        );

        return 0;
    }
}