<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Migration;

use PDO;
use Sterisma\Flashmig\Migration\MigrationDefinition;
use Sterisma\Flashmig\Migration\MigrationRepository;

/**
 * MigrationRunner is only responsible for running single migration
 * 
 * Responsibility of this class:
 * - 1. Start transaction
 * - 2. execute up()
 * - 3. store migration into repository
 * - 4. commit transaction
 * - 5. rollback if exception thrown
 */

class MigrationRunner
{
    public function __construct(
        protected PDO $pdo,
        protected MigrationRepository $repository
    ) {}

    /**
     * Execute all pending up migrations
     */
    public function migrate(MigrationDefinition $definition, int $batch): void
    {
        $this->pdo->beginTransaction();

        try {
            $definition->migration()->up($this->pdo);

            $this->repository->markExecuted(
                $definition->version(),
                $batch
            );

            $this->pdo->commit();
        } catch (\Throwable $th) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $th;
        }
    }

    /**
     * Execute all down migrations
     */
    public function rollback(MigrationDefinition $definition): void
    {
        $this->pdo->beginTransaction();

        try {
            $definition->migration()->down($this->pdo);

            $this->repository->removeVersion(
                $definition->version()
            );

            $this->pdo->commit();
        } catch (\Throwable $th) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $th;
        }
    }
}
