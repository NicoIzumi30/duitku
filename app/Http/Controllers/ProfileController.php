<?php

namespace App\Http\Controllers;

use App\Actions\Profile\UpdatePasswordAction;
use App\Actions\Profile\UpdateProfileAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function __construct(
        private UpdateProfileAction $updateProfileAction,
        private UpdatePasswordAction $updatePasswordAction
    ) {}

    /**
     * Display the profile page.
     */
    public function index()
    {
        return view('profile.index');
    }

    /**
     * Update user profile.
     */
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . Auth::id()],
            'phone' => ['nullable', 'string', 'max:20'],
            'birth_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
            'photo' => ['nullable', 'string'], // Base64 encoded
        ]);

        $this->updateProfileAction->execute(Auth::user(), $validated);

        return redirect()->route('profile.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Update user password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        try {
            $this->updatePasswordAction->execute(
                Auth::user(),
                $validated['current_password'],
                $validated['new_password']
            );

            return redirect()->route('profile.index')
                ->with('success', 'Password berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->route('profile.index')
                ->with('error', $e->getMessage());
        }
    }
}

