<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Migration;

use PDO;

/**
 * Base class for all migration
 * 
 * Each migration must implement these two methods:
 * - up()   : commit changings to schema/data 
 * - down() : rollback changes to schema/data
 */
abstract class Migration
{
    /**
     * Commit migration
     */
    abstract public function up(PDO $pdo): void;

    /**
     * Cancel and rolledback migration
     */
    abstract public function down(PDO $pdo): void;
}
