<?php

namespace App\Http\Resources;

use App\Models\Group;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminResource extends JsonResource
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
            'username' => $this->username,
            'manageable_type' => $this->manageable_type,
            'manageable_id' => $this->manageable_id,
            'roles' => $this->whenLoaded('roles', function () {
                return RoleResource::collection($this->roles);
            }),
            'roles_names' => $this->whenLoaded('roles', function () {
                return $this->roles->pluck('name');
            }),
            'manageable' => $this->whenLoaded('manageable', function () {
                if ($this->manageable instanceof Village) {
                    return new VillageResource($this->manageable);
                } elseif ($this->manageable instanceof Group) {
                    return new GroupResource($this->manageable);
                }
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
