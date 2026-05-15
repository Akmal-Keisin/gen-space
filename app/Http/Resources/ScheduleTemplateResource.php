<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScheduleTemplateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'clock_in' => $this->clock_in,
            'clock_out' => $this->clock_out,
            'manageable_type' => $this->manageable_type,
            'manageable_id' => $this->manageable_id,
            'manageable' => $this->whenLoaded('manageable'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
