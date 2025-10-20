<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegionResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'regency_id' => $this->regency_id,
            'regency' => $this->whenLoaded('regency', fn() => [
                'id' => $this->regency->id,
                'regency' => $this->regency->regency,
                'type' => $this->regency->type,
                'province' => $this->whenLoaded('regency', fn() => [
                    'id' => $this->regency->province->id ?? null,
                    'province' => $this->regency->province->province ?? null,
                ]),
            ]),
        ];
    }
}
