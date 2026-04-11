<?php

namespace App\Http\Requests\Master;

use App\Constant\UserCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('master-data.users:create') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:255', 'unique:users,phone_number'],
            'category' => ['required', 'string', Rule::in(UserCategory::values())],
            'village_id' => ['nullable', 'integer', 'exists:villages,id'],
            'group_id' => ['nullable', 'integer', 'exists:groups,id'],
            'password' => ['nullable', 'string', 'confirmed'],
        ];
    }
}
