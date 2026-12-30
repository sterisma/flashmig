<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Validator;

use Closure;
use InvalidArgumentException;

final class ConfigurationValidator
{
    public function validate(array $config): void
    {
        $this->validateMigrationPath($config);

        $this->validateTable($config);

        $this->validatePdoFactory($config);
    }

    protected function validateMigrationPath(array $config): void
    {
        if (! array_key_exists('migration_path', $config)) {
            throw new InvalidArgumentException(
                "Missing configuration key 'migration_path' "
            );
        }

        if (! is_string($config['migration_path'])) {
            throw new InvalidArgumentException(
                "'migration_path' must be a string"
            );
        }

        // if (! is_dir(
        //     $config['migration_path']
        // )) {
        //     throw new InvalidArgumentException(
        //         sprintf(
        //             'Migration directory [%s] does not exists. ',
        //             $config
        //         )
        //     );
        // }
    }

    protected function validateTable(array $config): void
    {
        if (
            isset($config['table'])
            &&
            ! is_string($config['table'])
        ) {
            throw new InvalidArgumentException(
                "'table' must be a string"
            );
        }
    }

    protected function validatePdoFactory(array $config): void
    {
        if (
            ! array_key_exists('pdo', $config)
        ) {
            throw new InvalidArgumentException(
                "Missing configuration key 'pdo' "
            );
        }

        if (
            ! $config['pdo'] instanceof Closure
        ) {
            throw new InvalidArgumentException(
                "'pdo' must be a Closure returning PDO."
            );
        }

        $pdo = $config['pdo']();

        if (! $pdo instanceof \PDO) {
            throw new InvalidArgumentException(
                "'pdo' must return an instance of PDO."
            );
        }
    }
}
