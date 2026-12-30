<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console\Commands;

use Sterisma\Flashmig\Migration\MigrationManager;
use Sterisma\Flashmig\Console\Command;
use RuntimeException;

class UpCommand implements Command
{
    public function __construct(
        protected MigrationManager $manager
    ) {}

    public function execute(array $arguments): int
    {

        $version = $arguments[0] ?? null;

        if ($version === null) {
            throw new RuntimeException(
                'Migration version is required.'
            );
        }

        $migration = $this->manager
            ->up($version);

        echo sprintf(
            "[OK] %s\n",
            $migration->version()
        );

        return 0;
    }
}
