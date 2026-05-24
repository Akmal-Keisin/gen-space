<?php

namespace App\Http\Requests\Main\Scheduling;

use App\Constant\ManageableType;
use App\Constant\UserCategory;
use App\Models\Group;
use App\Models\Village;
use Illuminate\Contracts\Validation\ValidationRule;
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->user();

        return [
            'name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'clock_in' => ['required', 'date_format:H:i'],
            'clock_out' => ['required', 'date_format:H:i', 'after:clock_in'],
            'user_categories' => ['required', 'array'],
            'user_categories.*' => [Rule::in(UserCategory::values())],
            'manageable_type' => [
                $user?->manageable_type ? 'required' : 'nullable',
                'string',
                Rule::in(ManageableType::values()),
                function ($attribute, $value, $fail) use ($user) {
                    if ($user?->manageable_type) {
                        if ($user->manageable_type === 'region') {
                            if (! in_array($value, ['region', 'village', 'group'])) {
                                $fail('You are not authorized to select this scope.');
                            }
                        } elseif ($user->manageable_type === 'village') {
                            if (! in_array($value, ['village', 'group'])) {
                                $fail('You are not authorized to select this scope.');
                            }
                        } elseif ($user->manageable_type === 'group') {
                            if ($value !== 'group') {
                                $fail('You are not authorized to select this scope.');
                            }
                        }
                    }
                },
            ],
            'region_id' => [
                Rule::requiredIf(fn () => in_array($this->manageable_type, ['region', 'village', 'group'])),
                'nullable',
                'integer',
                function ($attribute, $value, $fail) use ($user) {
                    if ($user?->manageable_type === 'region') {
                        if ($value != $user->manageable_id) {
                            $fail('You can only select your assigned region.');
                        }
                    } elseif ($user?->manageable_type === 'village') {
                        $village = Village::find($user->manageable_id);
                        if (! $village || $value != $village->region_id) {
                            $fail('Invalid region selected.');
                        }
                    } elseif ($user?->manageable_type === 'group') {
                        $group = Group::with('village')->find($user->manageable_id);
                        if (! $group || ! $group->village || $value != $group->village->region_id) {
                            $fail('Invalid region selected.');
                        }
                    }
                },
                'exists:regions,id',
            ],
            'village_id' => [
                Rule::requiredIf(fn () => in_array($this->manageable_type, ['village', 'group'])),
                'nullable',
                'integer',
                function ($attribute, $value, $fail) use ($user) {
                    if ($user?->manageable_type === 'village') {
                        if ($value != $user->manageable_id) {
                            $fail('You can only select your assigned village.');
                        }
                    } elseif ($user?->manageable_type === 'group') {
                        $group = Group::find($user->manageable_id);
                        if (! $group || $value != $group->village_id) {
                            $fail('Invalid village selected.');
                        }
                    }
                },
                'exists:villages,id',
            ],
            'group_id' => [
                Rule::requiredIf(fn () => $this->manageable_type === 'group'),
                'nullable',
                'integer',
                function ($attribute, $value, $fail) use ($user) {
                    if ($user?->manageable_type === 'group') {
                        if ($value != $user->manageable_id) {
                            $fail('You can only select your assigned group.');
                        }
                    }
                },
                'exists:groups,id',
            ],
        ];
    }
}
