<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class FacilityResource extends BaseJsonResource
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
            'name' => $this->name,
            'type' => $this->type,
            'company_id' => $this->company_id,
            'description' => $this->description,
            'photo_url' => $this->photo ? Storage::url($this->photo) : null,
            'location' => $this->location,
            'coordinates' => $this->coordinates,
            'installation_date' => $this->installation_date?->format('d-m-Y'),
            'material' => $this->material,
            'max_leakage_speed' => $this->max_leakage_speed,
            'max_methane_level' => $this->max_methane_level,
            'code' => $this->code,
            'company' => CompanyResource::make(
                $this->whenLoaded('company')
            ),
        ];
    }
}
