<?php

namespace App\Models\Report;

use App\Models\Media\Media;
use Illuminate\Database\Eloquent\Model;

class GoqiReport extends Model
{
    protected $fillable = [
        'report_id','image_media_id','video1_media_id','video2_media_id','csv_media_id',
        'output_pdf_media_id','rows_count','score'
    ];
    protected $casts = ['score' => 'decimal:2'];

    public function report(){ return $this->belongsTo(Report::class); }


    public function image(){ return $this->belongsTo(Media::class,'image_media_id'); }
    public function video1(){ return $this->belongsTo(Media::class,'video1_media_id'); }
    public function video2(){ return $this->belongsTo(Media::class,'video2_media_id'); }
    public function csv(){ return $this->belongsTo(Media::class,'csv_media_id'); }
    public function outputPdf(){ return $this->belongsTo(Media::class,'output_pdf_media_id'); }

}
