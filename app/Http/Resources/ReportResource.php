<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportResource extends BaseJsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'company_id'   => $this->company_id,
            'facility_id'  => $this->facility_id,
            'author_id'    => $this->author_id,
            'reviewer_id'  => $this->reviewer_id,
            'code'         => $this->code,
            'type'         => $this->type,
            'state'        => $this->state,
            'reported_at'  => $this->reported_at?->toISOString(),
            'title'        => $this->title,
            'summary'      => $this->summary,
            'payload'      => $this->payload,
            'media_count'  => $this->media_count,
            'reject_reason'=> $this->reject_reason,
            'created_at'   => $this->created_at?->toISOString(),
            'updated_at'   => $this->updated_at?->toISOString(),

            // расширения (подтягиваются, если загружены в контроллере)
            'goqi'     => $this->whenLoaded('goqi', fn() => [
                'image_media_id'  => $this->goqi->image_media_id,
                'video1_media_id' => $this->goqi->video1_media_id,
                'video2_media_id' => $this->goqi->video2_media_id,
                'csv_media_id'    => $this->goqi->csv_media_id,
                'output_pdf_media_id' => $this->goqi->output_pdf_media_id,
                'rows_count'      => $this->goqi->rows_count,
                'score'           => (float) $this->goqi->score,
            ]),
            'eyecsite' => $this->whenLoaded('eyecsite', fn() => [
                'photo_media_id' => $this->eyecsite->photo_media_id,
                'video_media_id' => $this->eyecsite->video_media_id,
                'docx_media_id'  => $this->eyecsite->docx_media_id,
                'xlsx_media_id'  => $this->eyecsite->xlsx_media_id,
                'output_media_id'=> $this->eyecsite->output_media_id,
                'score'          => optional($this->eyecsite->score, fn($s)=> (float)$s),
                'metrics'        => $this->eyecsite->metrics,
            ]),
            'ldar'     => $this->whenLoaded('ldar', fn() => [
                'leaks_found'          => $this->ldar->leaks_found,
                'leaks_fixed'          => $this->ldar->leaks_fixed,
                'total_cost'           => optional($this->ldar->total_cost, fn($c)=> (float)$c),
                'work_date'            => optional($this->ldar->work_date)?->toDateString(),
                'next_inspection_date' => optional($this->ldar->next_inspection_date)?->toDateString(),
                'contractor'           => $this->ldar->contractor,
                'technicians'          => $this->ldar->technicians,
                'materials_used'       => $this->ldar->materials_used,
                'notes'                => $this->ldar->notes,
            ]),
        ];
    }
}
