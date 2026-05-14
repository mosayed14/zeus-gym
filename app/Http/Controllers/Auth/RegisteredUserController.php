<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use App\Http\Requests\SubscriberRegistrationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class RegisteredUserController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(SubscriberRegistrationRequest $request): RedirectResponse
    {
        try {
            $user = $this->authService->registerSubscriber($request->validated());
            
            Auth::login($user);
            
            return redirect()
                ->route('subscriber.subscription.plans')
                ->with('success', 'Account created successfully! Please select a membership plan.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['registration' => 'Registration failed. Please try again.']);
        }
    }
}
