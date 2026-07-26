<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthRepository
{
    public function attemptLogin(array $credentials): bool
    {
        return Auth::attempt($credentials);
    }

    public function logout(): void
    {
        Auth::logout();
    }

    /**
     * Create a new user with role_id = 2 (User).
     */
    public function register(string $name, string $email, string $password): User
    {
        $userRole = Role::where('name', 'User')->first();

        return User::create([
            'name'     => $name,
            'email'    => $email,
            'password' => Hash::make($password),
            'role_id'  => $userRole?->id ?? 2,
        ]);
    }

    /**
     * Check whether a user with the given email already exists.
     */
    public function emailExists(string $email): bool
    {
        return User::where('email', $email)->exists();
    }

    /**
     * Return the role name of the currently authenticated user.
     */
    public function currentUserRole(): ?string
    {
        return Auth::user()?->role?->name;
    }
}
