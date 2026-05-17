<?php

namespace App\Http\Controllers\Main\Scheduling;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ActionDeleteScheduleController extends Controller
{
    public function __invoke(Schedule $schedule): RedirectResponse
    {
        Gate::authorize('scheduling:delete');

        $schedule->delete();

        return redirect()->route('scheduling.index')->with('success', 'Schedule deleted successfully.');
    }
}
