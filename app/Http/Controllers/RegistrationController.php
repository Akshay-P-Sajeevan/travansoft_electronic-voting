<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVoterRegistrationRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    /**
     * Show the voter registration form.
     */
    public function create(): View
    {
        return view('voter.register');
    }

    /**
     * Register a new voter.
     */
    public function store(StoreVoterRegistrationRequest $request): RedirectResponse
    {
        $user = $this->authService->registerVoter($request->validated());
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('vote.index')->with('success', 'Registration successful. You can now cast your vote.');
    }
}
