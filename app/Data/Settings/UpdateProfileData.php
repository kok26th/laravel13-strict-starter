<?php

declare(strict_types=1);

namespace App\Data\Settings;

final readonly class UpdateProfileData
{
    public function __construct(
        public string $name,
        public string $email,
    ) {}
}
