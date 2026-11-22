<?php

declare(strict_types=1);

namespace App\Actions\Settings;

use App\Data\Settings\UpdatePasswordData;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final readonly class UpdatePasswordAction
{
    /**
     * Update the given user's password.
     */
    public function handle(User $user, UpdatePasswordData $data): User
    {
        return DB::transaction(static function () use ($user, $data): User {
            $user->update([
                'password' => $data->password,
            ]);

            return $user;
        });
    }
}
