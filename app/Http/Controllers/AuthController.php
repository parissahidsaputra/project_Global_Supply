<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}

    // ── Login ─────────────────────────────────────────────────────────

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $redirect = $this->authService->login($credentials, $request);

        if ($redirect) {
            return redirect()->intended($redirect);
        }

        return back()->withErrors([
            'email' => __('auth.invalid_credentials'),
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request);
        return redirect('/login');
    }

    // ── Register ──────────────────────────────────────────────────────

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required'],
        ]);

        $this->authService->register(
            $request->input('name'),
            $request->input('email'),
            $request->input('password')
        );

        return redirect()->route('login')
            ->with('register_success', __('auth.register_success'));
    }
}
