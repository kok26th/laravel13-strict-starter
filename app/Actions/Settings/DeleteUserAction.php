<?php

declare(strict_types=1);

namespace App\Actions\Settings;

use App\Models\User;
use Illuminate\Support\Facades\DB;

final readonly class DeleteUserAction
{
    /**
     * Permanently delete the given user account.
     */
    public function handle(User $user): void
    {
        DB::transaction(static function () use ($user): void {
            $user->delete();
        });
    }
}
