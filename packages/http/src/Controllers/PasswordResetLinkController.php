<?php

namespace Larch\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Inertia\Response;

class PasswordResetLinkController extends Controller
{
    /**
     * Show the forgot password form.
     */
    public function create(): Response
    {
        return inertia('auth/forgot-password');
    }

    /**
     * Send a password reset link to the given email address.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email'),
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', __($status));
        }

        return back()
            ->onlyInput('email')
            ->withErrors(['email' => __($status)]);
    }
}
