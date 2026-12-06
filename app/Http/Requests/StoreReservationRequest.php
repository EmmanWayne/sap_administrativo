<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('reservations.create') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'academic_period_id' => ['required', 'integer', Rule::exists('academic_periods', 'id')->where('is_active', true)],
            'academic_year_id' => ['required', 'integer', Rule::exists('academic_years', 'id')->where('is_active', true)],
            'department_id' => ['required', 'integer', Rule::exists('departments', 'id')->where('is_active', true)],
            'space_id' => ['required', 'integer', Rule::exists('spaces', 'id')],
            'reservation_date' => ['required', 'date_format:Y-m-d'],
            'starts_at' => ['required', 'date_format:H:i'],
            'ends_at' => ['required', 'date_format:H:i', 'after:starts_at'],
            'activity_name' => ['required', 'string', 'min:3', 'max:255'],
            'responsible_name' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'observations' => ['nullable', 'string', 'max:2000'],
            'resources' => ['sometimes', 'array'],
            'resources.*.resource_id' => ['required', 'integer', 'distinct', Rule::exists('resources', 'id')->where('is_active', true)],
            'resources.*.quantity' => ['nullable', 'integer', 'min:1'],
            'resources.*.description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
