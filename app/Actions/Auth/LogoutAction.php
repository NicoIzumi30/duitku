<?php

namespace App\Actions\Auth;

use Illuminate\Support\Facades\Auth;

class LogoutAction
{
    /**
     * Execute the logout action.
     *
     * @return void
     */
    public function execute(): void
    {
        Auth::logout();
    }
}
