<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console;

use RuntimeException;
use Sterisma\Flashmig\Console\CommandDescriptor;

class CommandRegistry
{
    /**
     * @var array<string, CommandDescriptor>
     */
    protected array $commands = [];

    public function register(CommandDescriptor $descriptor): void
    {
        $name = $descriptor->name();

        if (isset($this->commands[$name])) {
            throw new RuntimeException(
                sprintf(
                    'Command [%s] already registered.',
                    $name
                )
            );
        }

        $this->commands[$name] = $descriptor;
    }

    public function has(string $name): bool
    {
        return isset(
            $this->commands[$name]
        );
    }

    public function get(string $name): CommandDescriptor
    {
        if (! $this->has($name)) {
            throw new RuntimeException(
                sprintf(
                    'Command [%s] not found.',
                    $name
                )
            );
        }

        return $this->commands[$name];
    }

    /**
     * @return array<string, CommandDescriptor>
     */
    public function all(): array
    {
        return $this->commands;
    }
}
