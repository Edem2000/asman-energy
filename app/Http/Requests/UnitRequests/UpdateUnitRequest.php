<?php

namespace App\Http\Requests\UnitRequests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUnitRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $types = ['boiler','pipeline','tank','valve','other'];
        $statuses = ['active','maintenance','inactive','decommissioned'];
        $leakUnits = ['l_min','g_s','m3_h'];
        $methaneUnits = ['ppm','%vol'];

        return [
            'company_id' => ['sometimes','integer','exists:companies,id'],
            'facility_id'=> ['sometimes','integer','exists:facilities,id'],

            'name' => ['sometimes','string','max:255'],
            'description' => ['sometimes','nullable','string'],

            'type' => ['sometimes','string', Rule::in($types)],
            'state' => ['sometimes','string', Rule::in($statuses)],

            'installation_date' => ['sometimes','nullable','date'],
            'material' => ['sometimes','nullable','string','max:128'],

            'max_leakage_speed_value' => ['sometimes','nullable','numeric'],
            'max_leakage_speed_unit'  => ['sometimes','nullable','string', Rule::in($leakUnits)],
            'max_methane_level_value' => ['sometimes','nullable','numeric'],
            'max_methane_level_unit'  => ['sometimes','nullable','string', Rule::in($methaneUnits)],

            'photo_url' => ['sometimes','nullable','string','max:1024'],
        ];
    }
}
