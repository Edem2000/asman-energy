<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class UnitResource extends BaseJsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_id'  => $this->company_id,
            'facility_id' => $this->facility_id,

            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,

            'type' => $this->type,
            'status' => $this->status,

            'installation_date' => optional($this->installation_date)?->toDateString(),
            'material' => $this->material,

            'max_leakage_speed' => [
                'value' => $this->max_leakage_speed_value,
                'unit'  => $this->max_leakage_speed_unit,
            ],
            'max_methane_level' => [
                'value' => $this->max_methane_level_value,
                'unit'  => $this->max_methane_level_unit,
            ],

            'photo_url' => $this->photo_url,

            'created_by' => $this->created_by,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            'company' => CompanyResource::make(
                $this->whenLoaded('company')
            ),

            'facility' => FacilityResource::make(
                $this->whenLoaded('facility')
            ),

        ];
    }
}
