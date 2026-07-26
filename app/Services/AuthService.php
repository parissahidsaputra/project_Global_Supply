<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\AuthRepository;
use Illuminate\Http\Request;

class AuthService
{
    public function __construct(protected AuthRepository $authRepository) {}

    /**
     * Attempt login. Returns redirect path based on role, or false on failure.
     */
    public function login(array $credentials, Request $request): string|false
    {
        if (!$this->authRepository->attemptLogin($credentials)) {
            return false;
        }

        $request->session()->regenerate();

        $role = $this->authRepository->currentUserRole();

        // Administrator → admin dashboard | everyone else → user dashboard
        return $role === 'Administrator' ? '/admin/dashboard' : '/dashboard';
    }

    /**
     * Register a new User-role account.
     * Returns the created user on success, or throws on duplicate email.
     */
    public function register(string $name, string $email, string $password): User
    {
        return $this->authRepository->register($name, $email, $password);
    }

    public function logout(Request $request): void
    {
        $this->authRepository->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
