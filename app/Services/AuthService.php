<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * Register a new voter.
     */
    public function registerVoter(array $data): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_VOTER,
        ]);

        return $user;
    }

    /**
     * Attempt login for voter or admin. Returns the authenticated user or throws.
     */
    public function login(array $credentials, string $role): User
    {
        if (! Auth::attempt($credentials, request()->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('These credentials do not match our records.'),
            ]);
        }

        request()->session()->regenerate();
        $user = Auth::user();

        if ($user->role !== $role) {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            throw ValidationException::withMessages([
                'email' => $role === User::ROLE_ADMIN
                    ? 'This account is not an admin account.'
                    : 'Please use the voter login page.',
            ]);
        }

        return $user;
    }

    /**
     * Log out the current user.
     */
    public function logout(): void
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
}
