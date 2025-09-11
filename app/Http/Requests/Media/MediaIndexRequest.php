<?php

namespace App\Http\Requests\Media;

use Illuminate\Foundation\Http\FormRequest;

class MediaIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->check() ?? false;
    }

    public function rules(): array
    {
        return [
            'report_id' => ['nullable', 'integer', 'min:1'],
            'facility_id' => ['nullable', 'integer', 'min:1'],
            'company_id' => ['nullable', 'integer', 'min:1'],

            // фильтры
            'mime' => ['nullable', 'string', 'max:100'],

            // сортировка
            'sort_by' => ['nullable', 'in:created_at,size'],
            'sort_dir' => ['nullable', 'in:asc,desc'],

            // пагинация
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:200'],
        ];
    }

    public function validated($key = null, $default = null)
    {
        $v = parent::validated($key, $default);

        $v['sort_by'] = $v['sort_by'] ?? 'created_at';
        $v['sort_dir'] = $v['sort_dir'] ?? 'desc';
        $v['per_page'] = $v['per_page'] ?? 25;

        return $v;
    }
}
