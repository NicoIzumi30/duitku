<?php

namespace App\Actions\Profile;

use App\Models\User;

class UpdateProfileAction
{
    /**
     * Execute the update profile action.
     *
     * @param User $user
     * @param array $data
     * @return User
     */
    public function execute(User $user, array $data): User
    {
        $user->update([
            'name' => $data['name'] ?? $user->name,
            'email' => $data['email'] ?? $user->email,
            'phone' => $data['phone'] ?? $user->phone,
            'birth_date' => $data['birth_date'] ?? $user->birth_date,
            'address' => $data['address'] ?? $user->address,
            'photo' => $data['photo'] ?? $user->photo,
        ]);

        return $user->fresh();
    }
}
