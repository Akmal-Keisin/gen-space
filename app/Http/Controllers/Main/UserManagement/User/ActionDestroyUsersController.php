<?php

namespace App\Http\Controllers\Main\UserManagement\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class ActionDestroyUsersController extends Controller
{
    public function __invoke(User $user): RedirectResponse
    {
        $user->delete();

        return back()->with('success', __('user.messages.deleted'));
    }
}
