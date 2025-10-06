<?php

namespace App\Actions\Profile;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UpdatePasswordAction
{
    /**
     * Execute the update password action.
     *
     * @param User $user
     * @param string $currentPassword
     * @param string $newPassword
     * @return User
     * @throws \Exception
     */
    public function execute(User $user, string $currentPassword, string $newPassword): User
    {
        // Verify current password
        if (!Hash::check($currentPassword, $user->password)) {
            throw new \Exception('Current password is incorrect.');
        }

        // Update password
        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        return $user->fresh();
    }
}
