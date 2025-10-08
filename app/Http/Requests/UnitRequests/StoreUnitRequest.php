<?php

namespace App\Http\Requests\UnitRequests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUnitRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $types = ['boiler','pipeline','tank','valve','other'];
        $leakUnits = ['l_min','g_s', 'm3_h']; // расширяем по мере надобности
        $methaneUnits = ['ppm','%vol'];

        return [
            'company_id' => ['required','integer','exists:companies,id'],
            'facility_id'=> ['required','integer','exists:facilities,id'],

            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],

            'type' => ['required','string', Rule::in($types)],

            'installation_date' => ['nullable','date'],
            'material' => ['nullable','string','max:128'],

            'max_leakage_speed_value' => ['nullable','numeric'],
            'max_leakage_speed_unit'  => ['nullable','string', Rule::in($leakUnits)],
            'max_methane_level_value' => ['nullable','numeric'],
            'max_methane_level_unit'  => ['nullable','string', Rule::in($methaneUnits)],

            'photo_url' => ['nullable','string','max:1024'],
        ];
    }
}
