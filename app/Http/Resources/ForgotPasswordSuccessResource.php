<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class ForgotPasswordSuccessResource extends BaseJsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'success' => true,
            'message' => 'Password reset link sent to your email.',
        ];
    }
}
