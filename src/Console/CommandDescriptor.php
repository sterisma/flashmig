<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console;

use Closure;

final class CommandDescriptor
{
    public function __construct(
        protected string $name,
        protected string $description,
        protected bool $requiresConfiguration,
        protected Closure $factory
    ) {}

    public function name(): string
    {
        return $this->name;
    }

    public function description(): string
    {
        return $this->description;
    }

    public function requiresConfiguration(): bool
    {
        return $this->requiresConfiguration;
    }

    public function factory(): Closure
    {
        return $this->factory;
    }
}
