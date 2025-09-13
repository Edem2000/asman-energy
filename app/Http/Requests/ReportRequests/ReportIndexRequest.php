<?php

namespace App\Http\Requests\ReportRequests;

use Illuminate\Foundation\Http\FormRequest;

class ReportIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'company_id'  => ['nullable','integer','min:1'],
            'facility_id' => ['nullable','integer','min:1'],
            'type'        => ['nullable','string','in:goqi,eyecsite,ldar'],
            'state'       => ['nullable','string','in:draft,submitted,approved,rejected,archived'],
            'date_from'   => ['nullable','date'],
            'date_to'     => ['nullable','date','after_or_equal:date_from'],
            'search'      => ['nullable','string','max:255'],
            'sort_by'     => ['nullable','in:reported_at,created_at,media_count'],
            'sort_dir'    => ['nullable','in:asc,desc'],
            'per_page'    => ['nullable','integer','min:1','max:200'],
            'page'        => ['nullable','integer','min:1'],
        ];
    }
}
