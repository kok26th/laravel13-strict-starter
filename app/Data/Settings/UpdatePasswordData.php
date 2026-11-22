<?php

declare(strict_types=1);

namespace App\Data\Settings;

final readonly class UpdatePasswordData
{
    public function __construct(
        public string $password,
    ) {}
}
