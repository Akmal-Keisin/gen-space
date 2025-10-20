<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GroupResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'village_id' => $this->village_id,
            'village' => $this->whenLoaded('village', fn() => [
                'id' => $this->village->id,
                'name' => $this->village->name,
            ]),
        ];
    }
}
