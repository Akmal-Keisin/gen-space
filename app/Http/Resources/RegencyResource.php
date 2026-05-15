<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegencyResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'regency' => $this->regency,
            'type' => $this->type,
            'province_id' => $this->province_id,
            'province' => $this->whenLoaded('province', fn () => [
                'id' => $this->province->id,
                'province' => $this->province->province,
            ]),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
