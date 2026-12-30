<?php

declare(strict_types=1);

namespace Sterisma\Flashmig\Seeder;

use Sterisma\Flashmig\Seeder\Seeder;

final class SeederDefinition
{
    public function __construct(
        protected string $version,
        protected string $filepath,
        protected Seeder $seeder
    ) {
    }

    public function version(): string
    {
        return $this->version;
    }

    public function filepath(): string
    {
        return $this->filepath;
    }

    public function seeder(): Seeder
    {
        return $this->seeder;
    }
}
