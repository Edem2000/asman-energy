<?php

namespace App\Http\Requests\FacilityRequests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFacilityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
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
            'type' => ['required', 'in:pipeline,reservoir,equipment'],
            'company_id' => ['required', 'exists:companies,id'],
            'description' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'location' => ['required', 'string', 'max:255'],
            'coordinates' => ['nullable', 'string'],
            'installation_date' => ['required', 'date'],
            'material' => ['nullable', 'string', 'max:255'],
            'max_leakage_speed' => ['required', 'numeric', 'min:0'],
            'max_methane_level' => ['required', 'numeric', 'min:0'],
        ];
    }
}
