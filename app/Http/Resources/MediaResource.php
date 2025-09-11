<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class MediaResource extends BaseJsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'company_id'    => $this->company_id,
            'report_id'     => $this->report_id,
            'facility_id'   => $this->facility_id,
            'disk'          => $this->disk,
            'path'          => $this->path,
            'original_name' => $this->original_name,
            'mime'          => $this->mime,
            'size'          => $this->size,
            'checksum'      => $this->checksum,
            'meta'          => $this->meta,
            'url'           => $this->url(0),
            'created_at'    => $this->created_at,
        ];
    }
}
