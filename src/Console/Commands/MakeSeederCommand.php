<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console\Commands;

use RuntimeException;
use Sterisma\Flashmig\Console\Command;

class MakeSeederCommand implements Command
{
    public function __construct(
        protected string $seederDirectory
    ) {}

    public function execute(
        array $arguments
    ): int {
        $description = $arguments[0] ?? null;

        if (
            $description === null ||
            $description === ''
        ) {
            throw new RuntimeException(
                'Seeder description is required.'
            );
        }

        $this->validateDescription(
            $description
        );

        $filename = $this->generateFilename(
            $description
        );

        $filepath = rtrim(
            $this->seederDirectory,
            DIRECTORY_SEPARATOR
        )
            . DIRECTORY_SEPARATOR
            . $filename;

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

    protected function generateFilename(
        string $description
    ): string {
        $date = date('Ymd');

        $sequence = $this->nextSequence(
            $date
        );

        return sprintf(
            '%s_%04d_%s.php',
            $date,
            $sequence,
            $description
        );
    }

    protected function nextSequence(
        string $date
    ): int {
        $pattern = sprintf(
            '%s/%s_*.php',
            rtrim(
                $this->seederDirectory,
                DIRECTORY_SEPARATOR
            ),
            $date
        );

        $files = glob(
            $pattern
        );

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

    protected function validateDescription(
        string $description
    ): void {
        if (
            ! preg_match(
                '/^[a-z0-9_]+$/',
                $description
            )
        ) {
            throw new RuntimeException(
                sprintf(
                    'Invalid seeder description [%s].',
                    $description
                )
            );
        }
    }

    protected function stub(): string
    {
        return <<<'PHP'
        <?php

        declare(strict_types=1);

        use Sterisma\Flashmig\Seeder\Seeder;

        return new class extends Seeder
        {
            public function run(\PDO $pdo): void {
                // write your seeder query here
                $sql = "";

                // execute query
                $pdo->exec($sql);
            }
        };

        PHP;
    }
}
