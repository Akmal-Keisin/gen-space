<?php

namespace App\Http\Controllers\MasterData\Village;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VillageViewController extends Controller
{
    public function index()
    {
        return Inertia::render("village/IndexView");
    }
}
