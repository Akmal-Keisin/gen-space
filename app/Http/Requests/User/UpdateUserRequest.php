<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
	public function authorize(): bool
	{
		return $this->user()?->can('master-data.users:edit') ?? false;
	}

	public function rules(): array
	{
		$userId = $this->route('user')?->id ?? null;
		return [
			'group_id' => ['nullable', 'integer', 'exists:groups,id'],
			'name' => ['required', 'string', 'max:255'],
			'phone_number' => ['required', 'string', 'max:255', Rule::unique('users', 'phone_number')->ignore($userId)],
			'password' => ['nullable', 'string', 'confirmed'],
		];
	}
}
