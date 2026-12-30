<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console\Commands;

use Sterisma\Flashmig\Console\Command;
use Sterisma\Flashmig\Seeder\SeederManager;

class SeedCommand implements Command
{
    public function __construct(
        protected SeederManager $manager
    ) {}

    public function execute(
        array $arguments
    ): int {

        $seeders = $this->manager
            ->seed();

        if (empty($seeders)) {

            echo "No seeders found.\n";

            return 0;
        }

        echo "Seeding:\n\n";

        foreach ($seeders as $seeder) {

            echo sprintf(
                "[OK] %s\n",
                $seeder->version()
            );
        }

        echo "\nDone.\n";

        return 0;
    }
}
