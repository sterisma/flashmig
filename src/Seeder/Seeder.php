<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Seeder;

use PDO;

abstract class Seeder
{
    abstract public function run(
        PDO $pdo
    ): void;
}