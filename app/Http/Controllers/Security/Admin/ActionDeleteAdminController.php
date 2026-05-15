<?php

namespace App\Http\Controllers\Security\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ActionDeleteAdminController extends Controller
{
    public function __invoke(Admin $admin): RedirectResponse
    {
        // Prevent Super Admin from deleting themselves
        if ($admin->id === Auth::id() && $admin->hasRole('Super Admin')) {
            return back()->withErrors(['error' => 'Super Admin cannot delete their own account']);
        }

        $isCurrentUser = $admin->id === Auth::id();

        $admin->delete();

        // If deleting current user, logout
        if ($isCurrentUser) {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            return redirect()->route('login')->with('success', 'Your account has been deleted');
        }

        return redirect()->route('security.admins.index')->with('success', 'Admin deleted successfully');
    }
}
