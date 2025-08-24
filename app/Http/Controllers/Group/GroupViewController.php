<?php

namespace App\Http\Controllers\MasterData\Group;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GroupViewController extends Controller
{
    public function index()
    {
        return Inertia::render("group/IndexView");
    }
}
