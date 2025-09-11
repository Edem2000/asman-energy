<?php

namespace App\Models\Media;

use App\Models\Facility\Facility;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use SebastianBergmann\CodeCoverage\Report\Xml\Report;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'company_id','report_id','facility_id',
        'disk','path','original_name','mime','size','checksum','meta'
    ];

    protected $casts = ['meta' => 'array'];

    public function report()   { return $this->belongsTo(Report::class); }
    public function facility() { return $this->belongsTo(Facility::class); }

    public function url(int $ttlSeconds = 0): string {
        $disk = Storage::disk($this->disk);
        if (method_exists($disk, 'temporaryUrl') && $ttlSeconds > 0) {
            return $disk->temporaryUrl($this->path, now()->addSeconds($ttlSeconds));
        }
        return $disk->url($this->path);
    }
}
