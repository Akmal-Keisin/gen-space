<?php

namespace App\Http\Requests\Security;

use App\Constant\ManageableType;
use Illuminate\Foundation\Http\FormRequest;

class StoreAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('security.admin:create') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:admins,username', 'regex:/^[a-zA-Z0-9_-]+$/'],
            'manageable_type' => ['required', 'string', 'in:' . implode(',', ManageableType::values())],
            'region_id' => ['nullable', 'integer', 'exists:regions,id'],
            'village_id' => ['nullable', 'integer', 'exists:villages,id'],
            'group_id' => ['nullable', 'integer', 'exists:groups,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:roles,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.regex' => 'Username can only contain letters, numbers, underscores, and hyphens',
            'username.unique' => 'This username is already taken',
            'password.confirmed' => 'Password confirmation does not match',
            'roles.*.exists' => 'One or more selected roles are invalid',
        ];
    }
}
