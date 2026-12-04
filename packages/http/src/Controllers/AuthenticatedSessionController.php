<?php

namespace Larch\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Response;
use Larch\Http\Requests\LoginRequest;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show the sign in form.
     */
    public function create(): Response
    {
        return inertia('auth/login');
    }

    /**
     * Sign the user in.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials, $request->boolean('remember_me'))) {
            return back()
                ->onlyInput('email')
                ->withErrors(['email' => __('auth.failed')]);
        }

        $request->session()->regenerate();

        return redirect()->intended();
    }

    /**
     * Sign the user out.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
