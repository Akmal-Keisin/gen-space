<?php

namespace App\Http\Controllers\Main\Schedule\Template;

use App\Http\Controllers\Controller;
use App\Models\ScheduleTemplate;
use Illuminate\Http\RedirectResponse;

class ActionDeleteScheduleTemplateController extends Controller
{
    public function __invoke(ScheduleTemplate $scheduleTemplate): RedirectResponse
    {
        $scheduleTemplate->delete();

        return redirect()->route('schedule.templates.index')->with('success', 'Schedule template deleted successfully.');
    }
}
