<?php

namespace App\Domain;

final class CustomBlock
{
    public function __construct(
        public readonly int $number,
        public readonly string $name,
        public readonly string $aisles
    ) {}
}
