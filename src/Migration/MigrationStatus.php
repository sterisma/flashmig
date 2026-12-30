<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Migration;

final class MigrationStatus
{
    public function __construct(
        protected string $version,
        protected bool $executed
    ) {}

    public function version(): string
    {
        return $this->version;
    }

    public function executed(): bool
    {
        return $this->executed;
    }
}
