<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class CompanyResource extends BaseJsonResource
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
            'description' => $this->description,
            'address' => $this->address,
            'website' => $this->website,
            'establishment_year' => $this->establishment_year,
            'state' => $this->state,
            'admin' => $this->resource->admin() ? new UserResource($this->resource->admin()) : null,
            'operators' => UserResource::collection($this->whenLoaded('companies', $this->operators))
        ];
    }
}
