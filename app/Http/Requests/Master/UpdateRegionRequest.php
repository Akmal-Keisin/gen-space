<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRegionRequest extends FormRequest
{
	public function authorize(): bool
	{
		return $this->user()?->can('master-data.region:edit') ?? false;
	}

	public function rules(): array
	{
		return [
			'province_id' => ['required', 'integer', 'exists:provinces,id'],
			'regency_id' => ['required', 'integer', 'exists:regencies,id'],
			'name' => ['required', 'string', 'max:255'],
		];
	}
}
