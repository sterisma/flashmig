<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console\Commands;

use Override;
use RuntimeException;
use Sterisma\Flashmig\Console\Command;

class InitCommand implements Command
{
    #[Override]
    public function execute(array $arguments): int
    {
        $this->createMigrationDirectory();

        $this->createSeederDirectory();

        $this->createConfigurationFile();

        return 0;
    }

    /**
     * Create migration directory.
     */
    protected function createMigrationDirectory(): void
    {
        $directory = getcwd()
            . DIRECTORY_SEPARATOR
            . 'Migrations';

        if (is_dir($directory)) {
            echo "Exists: Migrations/\n";

            return;
        }

        if (! mkdir($directory, 0777, true)) {
            throw new RuntimeException(
                'Unable to create migration directory.'
            );
        }

        echo "Created: Migrations/\n";
    }

    /**
     * Create seeder directory.
     */
    protected function createSeederDirectory(): void
    {
        $directory = getcwd()
            . DIRECTORY_SEPARATOR
            . 'Seeders';

        if (is_dir($directory)) {
            echo "Exists: Seeders/\n";

            return;
        }

        if (! mkdir($directory, 0777, true)) {
            throw new RuntimeException(
                'Unable to create seeder directory.'
            );
        }

        echo "Created: Seeders/\n";
    }

    /**
     * Create configuration file.
     */
    protected function createConfigurationFile(): void
    {
        $filepath = getcwd()
            . DIRECTORY_SEPARATOR
            . 'flashmig_conf.php';

        if (file_exists($filepath)) {
            echo "Exists: flashmig_conf.php\n";

            return;
        }

        file_put_contents(
            $filepath,
            $this->configurationStub()
        );

        echo "Created: flashmig_conf.php\n";
    }

    /**
     * Configuration template.
     */
    protected function configurationStub(): string
    {
        return <<<'PHP'
        <?php

        declare(strict_types=1);

        $dbConfig = [
            'driver' => '',

            'host' => '',

            'port' => 0,

            'db_name' => '',

            'username' => '',

            'password' => '',
        ];

        return [
            /*
            * |------------------------
            * | Migration Path
            * |------------------------
            */

            'migration_path' => __DIR__ . '/Migrations',

            /*
            * |------------------------
            * | Seeder Path
            * |------------------------
            */

            'seeder_path' => __DIR__ . '/Seeders',

            /*
            * |------------------------
            * | Migration Schema
            * |------------------------
            */

            'schema' => 'flashmig',

            /*
            * |------------------------
            * | Migration Table
            * |------------------------
            */

            'table' => 'migrations',

            /*
            * |------------------------
            * | PDO Connection
            * |------------------------
            */

            'pdo' => static function () use ($dbConfig): \PDO {
                return new \PDO(
                    sprintf(
                        '%s:host=%s;port=%d;dbname=%s',
                        $dbConfig['driver'],
                        $dbConfig['host'],
                        $dbConfig['port'],
                        $dbConfig['db_name']
                    ),
                    $dbConfig['username'],
                    $dbConfig['password']
                );
            },
            
        ];
        PHP;
    }
}
