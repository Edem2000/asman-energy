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
            'description' => $this->description,
            'address' => $this->address,
            'state' => $this->state,
            'admin' => $this->resource->admin() ? new UserResource($this->resource->admin()) : null,
            'operators' => UserResource::collection($this->resource->operators()->get())
        ];
    }
}
