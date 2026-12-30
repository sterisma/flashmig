<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console\Commands;

use RuntimeException;
use Sterisma\Flashmig\Console\Command;
use Sterisma\Flashmig\Migration\MigrationManager;

class DownCommand implements Command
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
            ->down(
                $version
            );

        echo sprintf(
            "[Reverted] %s\n",
            $migration->version()
        );

        return 0;
    }
}
