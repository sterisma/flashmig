<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console\Commands;

use Override;
use RuntimeException;
use Sterisma\Flashmig\Console\Command;

class MakeCommand implements Command
{
    public function __construct(
        protected string $migrationDirectory
    ) {}

    #[Override]
    public function execute(array $arguments): int
    {
        $description = $arguments[0] ?? null;

        if ($description === null || $description === '') {
            throw new RuntimeException(
                'Migration description is required.'
            );
        }

        $filename = $this->generateFilename(
            $description
        );

        $filepath = rtrim(
            $this->migrationDirectory,
            DIRECTORY_SEPARATOR
        ) . DIRECTORY_SEPARATOR . $filename;

        file_put_contents(
            $filepath,
            $this->stub()
        );

        echo sprintf(
            "Created: %s\n",
            $filename
        );

        return 0;
    }

    /**
     * Create filename from description
    */
    protected function generateFilename(string $description): string
    {
        // validate descrption
        $this->validateDescription($description);

        $date = date("Ymd");

        $sequence = $this->nextSequence($date);

        return sprintf(
            '%s_%04d_%s.php',
            $date,
            $sequence,
            $description
        );
    }

    /**
     * Return next migration sequence number
    */
    protected function nextSequence(string $date): int
    {
        $pattern = sprintf(
            '%s/%s_*.php',
            rtrim(
                $this->migrationDirectory,
                DIRECTORY_SEPARATOR
            ),
            $date
        );

        $files = glob($pattern);

        if (empty($files)) {
            return 1;
        }

        sort($files);

        $lastFile = basename(
            end($files)
        );

        preg_match(
            '/^\d{8}_(\d{4})_/',
            $lastFile,
            $matches
        );

        return ((int) $matches[1]) + 1;
    }

    /**
     * Migration file template
    */
    protected function stub(): string
    {
        return <<<'PHP'
        <?php

        declare(strict_types=1);

        use Sterisma\Flashmig\Migration\Migration;

        return new class extends Migration
        {
            public function up(\PDO $pdo): void
            {
                // write your up migration query here
                $sql = "";

                // execute query
                $pdo->exec($sql);
            }

            public function down(\PDO $pdo): void
            {
                // write your down migration query here
                $sql = "";

                // execute query
                $pdo->exec($sql);
            }
        };
        PHP;
    }

    /**
     * Validate description
    */
    protected function validateDescription(string $description): void
    {
        if (! preg_match(
            '/^[a-z0-9_]+$/',
            $description
        )) {
            throw new RuntimeException(
                sprintf(
                    'Invalid migration description [%s].',
                    $description
                )
            );
        }
    }
}
