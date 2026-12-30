<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Seeder;

use PDO;
use Throwable;
use Sterisma\Flashmig\Seeder\SeederDefinition;

class SeederRunner
{
    public function __construct(
        protected PDO $pdo
    ) {
    }

    public function run(
        SeederDefinition $definition
    ): void {

        $this->pdo->beginTransaction();

        try {

            $definition
                ->seeder()
                ->run(
                    $this->pdo
                );

            $this->pdo->commit();

        } catch (Throwable $exception) {

            if (
                $this->pdo->inTransaction()
            ) {
                $this->pdo->rollBack();
            }

            throw $exception;
        }
    }
}