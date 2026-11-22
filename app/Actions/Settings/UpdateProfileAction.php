<?php

declare(strict_types=1);

namespace App\Actions\Settings;

use App\Data\Settings\UpdateProfileData;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final readonly class UpdateProfileAction
{
    /**
     * Update the given user's profile information.
     */
    public function handle(User $user, UpdateProfileData $data): User
    {
        return DB::transaction(function () use ($user, $data): User {
            $user->fill([
                'name' => $data->name,
                'email' => $data->email,
            ]);

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->save();

            return $user;
        });
    }
}
