<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class NarrowCompanyResource extends BaseJsonResource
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
            'state' => $this->state,
            'assigned_by' => optional($this->pivot)->assigned_by,
            'assigned_at' => optional($this->pivot)->created_at,
        ];
    }
}
