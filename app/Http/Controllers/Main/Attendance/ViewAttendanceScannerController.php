<?php

namespace App\Http\Controllers\Main\Attendance;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Inertia\Inertia;
use Inertia\Response;

class ViewAttendanceScannerController extends Controller
{
    public function __invoke(Attendance $attendance): Response
    {
        return Inertia::render('Main/Attendance/Scanner', [
            'attendance' => new \App\Http\Resources\AttendanceResource($attendance),
        ]);
    }
}
