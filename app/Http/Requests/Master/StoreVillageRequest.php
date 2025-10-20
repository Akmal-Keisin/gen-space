<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class StoreVillageRequest extends FormRequest
{
	public function authorize(): bool
	{
		return $this->user()?->can('master-data.village:create') ?? false;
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
