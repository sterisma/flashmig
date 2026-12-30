<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console\Commands;

use Override;
use Sterisma\Flashmig\Console\Command;
use Sterisma\Flashmig\Migration\MigrationManager;

class MigrateCommand  implements Command
{
    public function __construct(
        protected MigrationManager $manager
    ) {}

    #[Override]
    public function execute(array $arguments): int
    {
        $migrations = $this->manager->migrate();

        if (empty($migrations)) {
            echo "No pending migrations.\n";

            return 0;
        }

        echo "Migrating:\n\n";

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
