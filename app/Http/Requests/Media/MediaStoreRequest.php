<?php

namespace App\Http\Requests\Media;

use Illuminate\Foundation\Http\FormRequest;

class MediaStoreRequest extends FormRequest
{
    public function authorize(): bool {
        return $this->user()?->check() ?? false;
    }

    public function rules(): array {
        return [
            'file' => ['required','file','max:51200'], // 50MB
            'disk' => ['nullable','string','in:public,s3'],
        ];
    }
}
