<?php

declare(strict_types=1);

use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('authorizes admins and self-management according to UserPolicy', function (): void {
    $policy = new UserPolicy();

    $admin = User::factory()->admin()->create();
    $otherAdmin = User::factory()->admin()->create();
    $member = User::factory()->create();
    $otherMember = User::factory()->create();

    expect($policy->viewAny($admin))->toBeTrue()
        ->and($policy->viewAny($member))->toBeFalse()
        ->and($policy->view($admin, $member))->toBeTrue()
        ->and($policy->view($member, $member))->toBeTrue()
        ->and($policy->view($member, $otherMember))->toBeFalse()
        ->and($policy->update($admin, $member))->toBeTrue()
        ->and($policy->update($member, $member))->toBeTrue()
        ->and($policy->update($member, $otherMember))->toBeFalse()
        ->and($policy->delete($member, $member))->toBeTrue()
        ->and($policy->delete($member, $otherMember))->toBeFalse()
        ->and($policy->delete($admin, $member))->toBeTrue()
        ->and($policy->delete($admin, $otherAdmin))->toBeFalse();
});
