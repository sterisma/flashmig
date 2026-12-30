<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console\Commands;

use Sterisma\Flashmig\Console\Command;
use Sterisma\Flashmig\Migration\MigrationManager;



class FreshCommand implements Command
{
    public function __construct(
        protected MigrationManager $manager
    ) {}

    public function execute(
        array $arguments
    ): int {

        echo "Refreshing database...\n\n";

        $migrations = $this->manager->fresh();

        if (empty($migrations)) {

            echo "No migrations found.\n";

            return 0;
        }

        foreach ($migrations as $migration) {

            echo sprintf(
                "[OK] %s\n",
                $migration->version()
            );
        }

        echo "\nDone.\n";

        return 0;
    }
}
