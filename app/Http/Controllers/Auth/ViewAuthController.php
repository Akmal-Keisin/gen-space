<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class ViewAuthController extends Controller
{
    /**
     * Show the login page.
     */
    public function login(Request $request): Response
    {
        return Inertia::render('auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Show the registration page.
     */
    public function register(): Response
    {
        return Inertia::render('auth/Register');
    }

    /**
     * Show the password reset link request page.
     */
    public function forgotPassword(Request $request): Response
    {
        return Inertia::render('auth/ForgotPassword', [
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Show the password reset page.
     */
    public function resetPassword(Request $request): Response
    {
        return Inertia::render('auth/ResetPassword', [
            'email' => $request->email,
            'token' => $request->route('token'),
        ]);
    }

    /**
     * Show the confirm password page.
     */
    public function confirmPassword(): Response
    {
        return Inertia::render('auth/ConfirmPassword');
    }

    /**
     * Show the email verification prompt page.
     */
    public function verifyEmailPrompt(Request $request): RedirectResponse|Response
    {
        return $request->user()->hasVerifiedEmail()
                    ? redirect()->intended(route('dashboard', absolute: false))
                    : Inertia::render('auth/VerifyEmail', ['status' => $request->session()->get('status')]);
    }
}
