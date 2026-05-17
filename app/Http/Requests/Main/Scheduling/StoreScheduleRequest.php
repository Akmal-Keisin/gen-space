<?php

namespace App\Http\Requests\Main\Scheduling;

use App\Constant\UserCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreScheduleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('scheduling:create') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'open_gate_at' => ['required', 'date_format:H:i', 'before:clock_in'],
            'clock_in' => ['required', 'date_format:H:i'],
            'clock_out' => ['required', 'date_format:H:i', 'after:clock_in'],
            'user_categories' => ['required', 'array'],
            'user_categories.*' => [Rule::in(UserCategory::values())],
            'manageable_type' => ['nullable', 'string', 'in:'.implode(',', ManageableType::values())],
            'region_id' => ['nullable', 'integer', 'exists:regions,id'],
            'village_id' => ['nullable', 'integer', 'exists:villages,id'],
            'group_id' => ['nullable', 'integer', 'exists:groups,id'],
        ];
    }
}
