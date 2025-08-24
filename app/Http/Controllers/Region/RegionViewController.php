<?php

namespace App\Http\Controllers\MasterData\Region;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RegionViewController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('region/IndexView', []);
    }
}
