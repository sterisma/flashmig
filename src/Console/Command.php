<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console;

interface Command
{   
    /**
     * Execute command with arguments taken from CLI
    */
    public function execute(array $arguments): int;
}
