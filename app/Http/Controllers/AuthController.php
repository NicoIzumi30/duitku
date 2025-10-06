<?php

namespace App\Http\Controllers;

use App\Actions\Auth\LoginAction;
use App\Actions\Auth\LogoutAction;
use App\Actions\Auth\RegisterAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
        private RegisterAction $registerAction,
        private LoginAction $loginAction,
        private LogoutAction $logoutAction
    ) {}

    /**
     * Show the registration form.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = $this->registerAction->execute($validated);

        Auth::login($user);

        return redirect()->route('onboarding.index');
    }

    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $this->loginAction->execute(
            $validated,
            $request->boolean('remember')
        );

        $request->session()->regenerate();

        // Check if user has completed onboarding
        if (!Auth::user()->has_completed_onboarding) {
            return redirect()->route('onboarding.index');
        }

        return redirect()->intended(route('home'));
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request)
    {
        $this->logoutAction->execute();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
