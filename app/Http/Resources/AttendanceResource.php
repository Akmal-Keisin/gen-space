<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'schedule_id' => $this->schedule_id,
            'schedule_snapshot' => $this->schedule_snapshot,
            'date' => $this->date ? $this->date->format('Y-m-d') : null,
            'attendance_users' => AttendanceUserResource::collection($this->whenLoaded('attendanceUsers')),
        ];
    }
}
