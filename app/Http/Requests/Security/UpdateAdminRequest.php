<?php

namespace App\Http\Requests\Security;

use App\Constant\ManageableType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('security.admin:edit') ?? false;
    }

    public function rules(): array
    {
        $adminId = $this->route('admin')?->id ?? null;
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9_-]+$/', Rule::unique('admins', 'username')->ignore($adminId)],
            'manageable_type' => ['required', 'string', 'in:' . implode(',', ManageableType::values())],
            'region_id' => ['nullable', 'integer', 'exists:regions,id'],
            'village_id' => ['nullable', 'integer', 'exists:villages,id'],
            'group_id' => ['nullable', 'integer', 'exists:groups,id'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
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
