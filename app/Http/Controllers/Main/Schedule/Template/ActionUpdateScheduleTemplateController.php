<?php

namespace App\Http\Controllers\Main\Schedule\Template;

use App\Constant\ManageableType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Schedule\Template\UpdateScheduleTemplateRequest;
use App\Models\ScheduleTemplate;
use Illuminate\Http\RedirectResponse;

class ActionUpdateScheduleTemplateController extends Controller
{
    public function __invoke(UpdateScheduleTemplateRequest $request, ScheduleTemplate $scheduleTemplate): RedirectResponse
    {
        $data = $request->validated();
        $transformedData = [
            'name' => trim($data['name']),
            'clock_in' => trim($data['clock_in']),
            'clock_out' => trim($data['clock_out']),
            'manageable_type' => $data['manageable_type'] ? trim($data['manageable_type']) : null,
            'manageable_id' => null,
        ];

        if ($transformedData['manageable_type'] == ManageableType::REGION['value']) {
            $transformedData['manageable_id'] = $data['region_id'];
        } elseif ($transformedData['manageable_type'] == ManageableType::VILLAGE['value']) {
            $transformedData['manageable_id'] = $data['village_id'];
        } elseif ($transformedData['manageable_type'] == ManageableType::GROUP['value']) {
            $transformedData['manageable_id'] = $data['group_id'];
        }

        $scheduleTemplate->update($transformedData);

        return redirect()->route('schedule.templates.index')->with('success', 'Schedule template updated successfully.');
    }
}
