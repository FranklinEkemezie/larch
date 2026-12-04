<?php

namespace Larch\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Response;
use Larch\Core\Models\User;
use Larch\Http\Requests\RegisterUserRequest;

class UserController extends Controller
{
    /**
     * Show the form for creating a new account.
     */
    public function create(): Response
    {
        return inertia('auth/register');
    }

    /**
     * Create a new account and sign the user in.
     */
    public function store(RegisterUserRequest $request): RedirectResponse
    {
        $user = User::query()->create($request->validated());

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('home');
    }
}
