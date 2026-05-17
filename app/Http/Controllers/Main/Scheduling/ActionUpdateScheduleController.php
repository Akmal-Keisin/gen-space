<?php

namespace App\Http\Controllers\Main\Scheduling;

use App\Http\Controllers\Controller;
use App\Http\Requests\Main\Scheduling\UpdateScheduleRequest;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;

class ActionUpdateScheduleController extends Controller
{
    public function __invoke(UpdateScheduleRequest $request, Schedule $schedule): RedirectResponse
    {
        $schedule->update($request->validated());

        return redirect()->route('scheduling.index')->with('success', 'Schedule updated successfully.');
    }
}
