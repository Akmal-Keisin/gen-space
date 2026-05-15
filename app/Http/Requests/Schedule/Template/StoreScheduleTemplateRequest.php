<?php

namespace App\Http\Requests\Schedule\Template;

use App\Constant\ManageableType;
use Illuminate\Foundation\Http\FormRequest;

class StoreScheduleTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('schedule.templates:create') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'clock_in' => ['required', 'date_format:H:i'],
            'clock_out' => ['required', 'date_format:H:i'],
            'manageable_type' => ['nullable', 'string', 'in:' . implode(',', ManageableType::values())],
            'region_id' => ['nullable', 'integer', 'exists:regions,id'],
            'village_id' => ['nullable', 'integer', 'exists:villages,id'],
            'group_id' => ['nullable', 'integer', 'exists:groups,id'],
        ];
    }
}
