<?php

namespace App\Http\Controllers\Main\Scheduling;

use App\Http\Controllers\Controller;
use App\Http\Requests\Main\Scheduling\StoreScheduleRequest;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;

class ActionStoreScheduleController extends Controller
{
    public function __invoke(StoreScheduleRequest $request): RedirectResponse
    {
        Schedule::create($request->validated());

        return redirect()->route('scheduling.index')->with('success', 'Schedule created successfully.');
    }
}
