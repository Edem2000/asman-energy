<?php

namespace App\Models\Report;

use App\Models\Media\Media;
use Illuminate\Database\Eloquent\Model;

class EyecsiteReport extends Model
{
    protected $fillable = [
        'report_id','photo_media_id','video_media_id','docx_media_id','xlsx_media_id',
        'output_media_id','score','metrics'
    ];
    protected $casts = ['score' => 'decimal:2', 'metrics' => 'array'];

    public function report(){ return $this->belongsTo(Report::class); }

    public function photo(){ return $this->belongsTo(Media::class,'photo_media_id'); }
    public function video(){ return $this->belongsTo(Media::class,'video_media_id'); }
    public function docx(){ return $this->belongsTo(Media::class,'docx_media_id'); }
    public function xlsx(){ return $this->belongsTo(Media::class,'xlsx_media_id'); }
    public function output(){ return $this->belongsTo(Media::class,'output_media_id'); }
}
