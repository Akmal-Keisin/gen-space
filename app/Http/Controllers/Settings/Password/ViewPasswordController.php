<?php

namespace App\Http\Controllers\Settings\Password;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class ViewPasswordController extends Controller
{
    /**
     * Show the user's password settings page.
     */
    public function index(): Response
    {
        return Inertia::render('Settings/Password/Index');
    }
}
