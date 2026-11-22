<?php

declare(strict_types=1);

use App\Actions\Settings\DeleteUserAction;
use App\Actions\Settings\UpdatePasswordAction;
use App\Actions\Settings\UpdateProfileAction;
use App\Data\Settings\UpdatePasswordData;
use App\Data\Settings\UpdateProfileData;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('updates user profile and resets verification when email changes', function (): void {
    $user = User::factory()->create([
        'name' => 'Old Name',
        'email' => 'old@example.com',
    ]);

    $updated = app(UpdateProfileAction::class)->handle(
        $user,
        new UpdateProfileData(name: 'New Name', email: 'new@example.com'),
    );

    expect($updated->name)->toBe('New Name')
        ->and($updated->email)->toBe('new@example.com')
        ->and($updated->email_verified_at)->toBeNull()
        ->and($updated->role)->toBe(UserRole::Member);
});

it('updates user password via UpdatePasswordAction', function (): void {
    $user = User::factory()->create();

    app(UpdatePasswordAction::class)->handle(
        $user,
        new UpdatePasswordData(password: 'super-secret-password'),
    );

    expect(Hash::check('super-secret-password', $user->refresh()->password))->toBeTrue();
});

it('deletes user account via DeleteUserAction', function (): void {
    $user = User::factory()->create();

    app(DeleteUserAction::class)->handle($user);

    expect(User::query()->find($user->id))->toBeNull();
});
