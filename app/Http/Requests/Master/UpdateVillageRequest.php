<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVillageRequest extends FormRequest
{
	public function authorize(): bool
	{
		return $this->user()?->can('master-data.village:edit') ?? false;
	}

	public function rules(): array
	{
		return [
			'province_id' => ['required', 'integer', 'exists:provinces,id'],
			'regency_id' => ['required', 'integer', 'exists:regencies,id'],
			'region_id' => ['required', 'integer', 'exists:regions,id'],
			'name' => ['required', 'string', 'max:255'],
		];
	}
}
