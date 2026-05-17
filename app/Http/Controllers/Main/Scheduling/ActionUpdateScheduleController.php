<?php

namespace App\Http\Controllers\Main\Scheduling;

use App\Constant\ManageableType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Main\Scheduling\UpdateScheduleRequest;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;

class ActionUpdateScheduleController extends Controller
{
    public function __invoke(UpdateScheduleRequest $request, Schedule $schedule): RedirectResponse
    {
        $data = $request->validated();
        $transformedData = $data;
        $transformedData['manageable_id'] = null;

        if ($data['manageable_type'] == ManageableType::REGION['value']) {
            $transformedData['manageable_id'] = $data['region_id'];
        } elseif ($data['manageable_type'] == ManageableType::VILLAGE['value']) {
            $transformedData['manageable_id'] = $data['village_id'];
        } elseif ($data['manageable_type'] == ManageableType::GROUP['value']) {
            $transformedData['manageable_id'] = $data['group_id'];
        }

        $schedule->update($transformedData);

        return redirect()->route('scheduling.index')->with('success', 'Schedule updated successfully.');
    }
}
