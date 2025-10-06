<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterAction
{
    /**
     * Execute the registration action.
     *
     * @param array $data
     * @return User
     */
    public function execute(array $data): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Create default categories for new user
        $this->createDefaultCategories($user);

        // Create default accounts for new user
        $this->createDefaultAccounts($user);

        return $user;
    }

    /**
     * Create default categories for a new user.
     *
     * @param User $user
     * @return void
     */
    private function createDefaultCategories(User $user): void
    {
        $defaultCategories = [
            // Income categories
            ['name' => 'Gaji', 'type' => 'income'],
            ['name' => 'Bonus', 'type' => 'income'],
            ['name' => 'Freelance', 'type' => 'income'],
            ['name' => 'Investasi', 'type' => 'income'],
            ['name' => 'Lainnya', 'type' => 'income'],

            // Expense categories
            ['name' => 'Makanan', 'type' => 'expense'],
            ['name' => 'Transport', 'type' => 'expense'],
            ['name' => 'Belanja', 'type' => 'expense'],
            ['name' => 'Tagihan', 'type' => 'expense'],
            ['name' => 'Hiburan', 'type' => 'expense'],
            ['name' => 'Kesehatan', 'type' => 'expense'],
            ['name' => 'Pendidikan', 'type' => 'expense'],
            ['name' => 'Lainnya', 'type' => 'expense'],
        ];

        foreach ($defaultCategories as $category) {
            $user->categories()->create($category);
        }
    }

    /**
     * Create default accounts for a new user.
     *
     * @param User $user
     * @return void
     */
    private function createDefaultAccounts(User $user): void
    {
        $defaultAccounts = [
            ['name' => 'Cash', 'type' => 'cash', 'balance' => 0, 'is_active' => true],
            ['name' => 'Bank Account', 'type' => 'bank', 'balance' => 0, 'is_active' => true],
        ];

        foreach ($defaultAccounts as $account) {
            $user->accounts()->create($account);
        }
    }
}
