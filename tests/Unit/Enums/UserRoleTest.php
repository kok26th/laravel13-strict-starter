<?php

declare(strict_types=1);

use App\Enums\UserRole;

it('exposes readable labels and admin check', function (): void {
    expect(UserRole::Admin->value)->toBe('admin')
        ->and(UserRole::Admin->label())->toBe('Administrator')
        ->and(UserRole::Admin->isAdmin())->toBeTrue()
        ->and(UserRole::Member->value)->toBe('member')
        ->and(UserRole::Member->label())->toBe('Member')
        ->and(UserRole::Member->isAdmin())->toBeFalse();
});
