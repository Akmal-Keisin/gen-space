<?php

namespace App\Http\Controllers\Main\Attendance;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use Inertia\Inertia;
use Inertia\Response;

class ViewAttendanceScannerController extends Controller
{
    public function __invoke(Attendance $attendance): Response
    {
        return Inertia::render('Main/Attendance/Scanner', [
            'attendance' => new AttendanceResource($attendance),
        ]);
    }
}
