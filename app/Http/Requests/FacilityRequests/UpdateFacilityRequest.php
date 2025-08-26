<?php

namespace App\Http\Requests\FacilityRequests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFacilityRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'max:255'],
            'type' => ['sometimes', 'in:pipeline,reservoir,equipment'],
            'company_id' => ['sometimes', 'exists:companies,id'],
            'description' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'location' => ['sometimes', 'string', 'max:255'],
            'coordinates' => ['nullable', 'string'],
            'installation_date' => ['sometimes', 'date'],
            'material' => ['nullable', 'string', 'max:255'],
            'max_leakage_speed' => ['sometimes', 'numeric', 'min:0'],
            'max_methane_level' => ['sometimes', 'numeric', 'min:0'],
        ];
    }
}
