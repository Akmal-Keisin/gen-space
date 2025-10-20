<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
	/** @return array<string, mixed> */
	public function toArray(Request $request): array
	{
		return [
			'id' => $this->id,
			'name' => $this->name,
			'phone_number' => $this->phone_number,
			'group_id' => $this->group_id,
			'group' => $this->whenLoaded('group', fn() => [
				'id' => $this->group->id,
				'name' => $this->group->name,
			]),
			// expose flags for frontend permissions if provided later
		];
	}
}
