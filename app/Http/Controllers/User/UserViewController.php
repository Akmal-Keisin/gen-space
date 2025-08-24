<?php

namespace App\Http\Controllers\MasterData\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserViewController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('master-data/user/IndexView', []);
    }
}
