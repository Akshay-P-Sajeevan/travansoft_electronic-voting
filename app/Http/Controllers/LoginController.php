<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoginRequest;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Handles both voter and admin login (shared logic, different routes/views).
 */
class LoginController extends Controller
{
    private const TYPE_VOTER = 'voter';
    private const TYPE_ADMIN = 'admin';

    public function __construct(
        private AuthService $authService
    ) {}

    /**
     * Show the login form (voter or admin based on request path).
     */
    public function create(Request $request): View
    {
        $type = $this->resolveType($request);

        return view($type === self::TYPE_ADMIN ? 'admin.login' : 'voter.login', compact('type'));
    }

    /**
     * Authenticate the user (voter or admin).
     */
    public function store(StoreLoginRequest $request): RedirectResponse
    {
        $type = $this->resolveType($request);
        $role = $type === self::TYPE_ADMIN ? User::ROLE_ADMIN : User::ROLE_VOTER;

        try {
            $this->authService->login($request->validated(), $role);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput($request->only('email'));
        }

        $redirect = $type === self::TYPE_ADMIN
            ? redirect()->intended(route('admin.dashboard'))->with('success', 'Welcome, Admin.')
            : redirect()->intended(route('vote.index'))->with('success', 'Welcome back!');

        return $redirect;
    }

    /**
     * Log the user out and redirect to the appropriate login page.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $this->authService->logout();

        $type = $this->resolveType($request);
        $route = $type === self::TYPE_ADMIN ? 'admin.login' : 'voter.login';

        return redirect()->route($route)->with('success', 'You have been logged out.');
    }

    private function resolveType(Request $request): string
    {
        return str_contains($request->path(), 'admin') ? self::TYPE_ADMIN : self::TYPE_VOTER;
    }
}
