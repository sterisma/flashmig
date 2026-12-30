<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console\Commands;

use Override;
use Sterisma\Flashmig\Console\Command;
use Sterisma\Flashmig\Migration\MigrationManager;

class StatusCommand implements Command
{
    public function __construct(
        protected MigrationManager $manager
    ) {
    }

    #[Override]
    public function execute(
        array $arguments
    ): int {

        $statuses = $this->manager->status();

        if (empty($statuses)) {

            echo "No migrations found.\n";

            return 0;
        }

        echo "Migration Status\n\n";

        foreach ($statuses as $status) {

            $marker = $status->executed()
                ? 'Y'
                : 'N';

            echo sprintf(
                "[%s] %s\n",
                $marker,
                $status->version()
            );
        }

        echo PHP_EOL;

        return 0;
    }
}