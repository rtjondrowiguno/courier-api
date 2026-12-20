<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // no authorization
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $courier = $this->route('courier');
        $courierId = is_object($courier) ? $courier->id : $courier;

        return [
            'code' => ['sometimes', 'required', 'string', 'max:30', Rule::unique('couriers', 'code')->ignore($courierId)],
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'phone' => ['sometimes', 'required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120', Rule::unique('couriers', 'email')->ignore($courierId)],
            'vehicle_type' => ['sometimes', 'required', 'string', 'in:motor,mobil,van,truck'],
            'license_plate' => ['nullable', 'string', 'max:20'],
            'level' => ['sometimes', 'required', 'integer', 'between:1,5'],
            'is_active' => ['sometimes', 'boolean'],
            'registered_at' => ['sometimes', 'date'],
        ];
    }
}
