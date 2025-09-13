<?php

namespace App\Http\Requests\MediaRequests;

use Illuminate\Foundation\Http\FormRequest;

class MediaStoreRequest extends FormRequest
{
    public function authorize(): bool {
        return $this->user() !== null;
    }

    public function rules(): array {
        return [
            'file' => ['required','file','max:51200'], // 50MB
            'disk' => ['nullable','string','in:public,s3'],
        ];
    }
}
