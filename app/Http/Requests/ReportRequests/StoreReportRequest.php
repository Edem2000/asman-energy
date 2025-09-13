<?php

namespace App\Http\Requests\ReportRequests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReportRequest extends FormRequest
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
            'facility_id'  => ['required','integer','exists:facilities,id'],
            'type'         => ['required','string','in:goqi,eyecsite,ldar'],
            'reported_at'  => ['required','date'],

            'title'        => ['nullable','string','max:255'],
            'summary'      => ['nullable','string','max:5000'],
            'payload'      => ['nullable','array'],

            // универсальные вложения "прочее"
            'media_ids'    => ['nullable','array'],
            'media_ids.*'  => ['integer','min:1'],

            // --- роли для GOQI ---
            'media_roles'                  => ['nullable','array'],
            'media_roles.image_media_id'   => ['required_if:type,goqi','integer','min:1'],
            'media_roles.video1_media_id'  => ['required_if:type,goqi','integer','min:1'],
            'media_roles.video2_media_id'  => ['required_if:type,goqi','integer','min:1'],
            'media_roles.csv_media_id'     => ['required_if:type,goqi','integer','min:1'],

            // --- роли для EYECSITE ---
            'media_roles.photo_media_id'   => ['required_if:type,eyecsite','integer','min:1'],
            'media_roles.video_media_id'   => ['required_if:type,eyecsite','integer','min:1'],
            'media_roles.docx_media_id'    => ['required_if:type,eyecsite','integer','min:1'],
            'media_roles.xlsx_media_id'    => ['required_if:type,eyecsite','integer','min:1'],

            // --- блок LDAR (структура одной записи) ---
            'ldar'                        => ['nullable','array'],
            'ldar.leaks_found'           => ['nullable','integer','min:0'],
            'ldar.leaks_fixed'           => ['nullable','integer','min:0'],
            'ldar.total_cost'            => ['nullable','numeric','min:0'],
            'ldar.work_date'             => ['nullable','date'],
            'ldar.next_inspection_date'  => ['nullable','date','after_or_equal:ldar.work_date'],
            'ldar.contractor'            => ['nullable','string','max:255'],
            'ldar.technicians'           => ['nullable','array'],
            'ldar.technicians.*'         => ['string','max:255'],
            'ldar.materials_used'        => ['nullable','array'],
            'ldar.materials_used.*.name' => ['required_with:ldar.materials_used','string','max:255'],
            'ldar.materials_used.*.qty'  => ['nullable','numeric'],
            'ldar.materials_used.*.unit' => ['nullable','string','max:32'],
            'ldar.materials_used.*.cost' => ['nullable','numeric','min:0'],
            'ldar.notes'                 => ['nullable','string','max:20000'],
        ];
    }
}
