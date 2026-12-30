<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console\Commands;

use Override;
use Sterisma\Flashmig\Console\Command;
use Sterisma\Flashmig\Migration\MigrationManager;

class RollbackCommand implements Command
{
    public function __construct(
        protected MigrationManager $manager
    ) {}

    #[Override]
    public function execute(array $arguments): int
    {
        $migrations = $this->manager->rollback();

        if (empty($migrations)) {
            echo "No migrations to rollback.\n";

            return 0;
        }

        echo "Rolling Back:\n\n";

        foreach ($migrations as $migration) {
            echo sprintf(
                "[Reverted] %s\n",
                $migration->version()
            );
        }

        echo "\nDone.\n";

        return 0;
    }
}
