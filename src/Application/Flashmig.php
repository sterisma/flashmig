<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Application;

use PDO;
use RuntimeException;
use Sterisma\Flashmig\Database\Platform;
use Sterisma\Flashmig\Database\PlatformFactory;
use Sterisma\Flashmig\Migration\MigrationLoader;
use Sterisma\Flashmig\Migration\MigrationManager;
use Sterisma\Flashmig\Migration\MigrationRepository;
use Sterisma\Flashmig\Migration\MigrationRunner;
use Sterisma\Flashmig\Seeder\SeederLoader;
use Sterisma\Flashmig\Seeder\SeederManager;
use Sterisma\Flashmig\Seeder\SeederRepository;
use Sterisma\Flashmig\Seeder\SeederRunner;
use Sterisma\Flashmig\Validator\ConfigurationValidator;


final class Flashmig
{
    protected array $services = [];

    /**
     * @var array{
     *  migration_path: string,
     *  schema: string,
     *  table: string,
     *  pdo: \Closure
     * }
     */
    protected array $config;

    public function __construct(
        protected string $workingDirectory
    ) {
        $this->config = $this->loadConfiguration();
    }

    public function config(): array
    {
        return $this->config;
    }

    public function migrationPath(): string
    {
        return $this->config['migration_path'];
    }

    public function schema(): string
    {
        return $this->config['schema'] ?? 'flashmig';
    }

    public function table(): string
    {
        return $this->config['table'] ?? 'migrations';
    }

    public function pdo(): PDO
    {
        return $this->services['pdo'] ??= $this->createPdo();
    }

    public function platform(): Platform
    {
        return $this->services['platform'] ??= PlatformFactory::create($this->pdo());
    }

    public function repository(): MigrationRepository
    {
        return $this->services['repository']
            ??= new MigrationRepository(
                pdo: $this->pdo(),
                platform: $this->platform(),
                schema: $this->schema(),
                table: $this->table()
            );
    }

    public function loader(): MigrationLoader
    {
        return $this->services['loader']
            ??= new MigrationLoader();
    }

    public function runner(): MigrationRunner
    {
        return $this->services['runner']
            ??= new MigrationRunner(
                pdo: $this->pdo(),
                repository: $this->repository()
            );
    }

    public function manager(): MigrationManager
    {
        return $this->services['manager']
            ??= new MigrationManager(
                repository: $this->repository(),
                loader: $this->loader(),
                runner: $this->runner(),
                directory: $this->migrationPath()
            );
    }

    protected function loadConfiguration(): array
    {
        $configFile = getcwd()
            . DIRECTORY_SEPARATOR
            . 'flashmig_conf.php';

        if (! file_exists($configFile)) {
            throw new RuntimeException(
                'Flashmig has not been initialized. Run: php flashmig init'
            );
        }

        $config = require $configFile;

        (new ConfigurationValidator())->validate(
            $config
        );

        return $config;
    }

    protected function createPdo(): PDO
    {
        $pdoFactory = $this->config['pdo'];

        /**
         * @var \PDO
         */
        $pdo = $pdoFactory();

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        return $pdo;
    }

    public function seederLoader(): SeederLoader
    {
        return $this->services['seeder_loader']
            ??= new SeederLoader();
    }

    public function seederRunner(): SeederRunner
    {
        return $this->services['seeder_runner']
            ??= new SeederRunner($this->pdo());
    }

    public function seederRepository(): SeederRepository {
        return $this->services['seeder_repository'] 
            ??= new SeederRepository(
                $this->pdo()
            );
    }

    public function seederManager(): SeederManager
    {
        return $this->services['seeder_manager']
            ??= new SeederManager(
                loader: $this->seederLoader(),
                runner: $this->seederRunner(),
                repository: $this->seederRepository(),
                directory: $this->config['seeder_path']
            );
    }
}
