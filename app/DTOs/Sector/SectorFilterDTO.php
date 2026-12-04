<?php

namespace App\DTOs\Sector;

class SectorFilterDTO
{
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?bool $active = null,
        public readonly int $perPage = 15,
    ) {}
}
