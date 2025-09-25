<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class UserResource extends BaseJsonResource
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
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'department' => $this->department,
            'description' => $this->description,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'state' => $this->state,
            'companies' => NarrowCompanyResource::collection(
                $this->whenLoaded('companies', $this->companies)
            ),
            'created_at' => $this->created_at,
            'last_login_at' => $this->last_login_at,
            'login_counter' => $this->login_counter,
        ];
    }
}
