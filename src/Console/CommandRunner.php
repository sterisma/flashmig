<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Console;

class CommandRunner
{
    /**@property array<string, Command> $command*/
    protected array $commands = [];

    public function __construct(
        protected CommandRegistry $registry
    ) {}

    public function run(array $argv): int
    {
        /**
         * @var string|null
         * */
        $commandName = $argv[1] ?? null;

        if ($commandName === null) {
            $this->printHelp();

            return 1;
        }

        $descriptor = $this->registry->get(
            $commandName
        );

        $factory = $descriptor->factory();

        $command = $factory();

        return $command->execute(
            array_slice($argv, 2)
        );
    }

    protected function printHelp(): void
    {
        echo "Flashmig\n\n";
        echo "Available commands:\n";

        foreach (
            $this->registry->all()
            as $descriptor
        ) {
            echo sprintf(
                " %-15s %s\n",
                $descriptor->name(),
                $descriptor->description()
            );
        }

        echo PHP_EOL;
    }
}
