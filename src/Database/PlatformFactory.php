<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Database;

use PDO;
use RuntimeException;

final class PlatformFactory
{
    public static function create(PDO $pdo): Platform
    {
        $driver = $pdo->getAttribute(
            PDO::ATTR_DRIVER_NAME
        );

        return match ($driver) {
            'pgsql' => new PostgreSqlPlatform(),
            'mysql' => new MySqlPlatform(),
            'sqlite' => new SqlitePlatform(),
            'sqlsrv' => new SqlServerPlatform(),

            default => throw new RuntimeException(
                sprintf(
                    'Unsupported database driver [%s].',
                    $driver
                )
            ),
        };
    }
}
