<?php

namespace App\Models\Report;

use App\Models\Company\Company;
use App\Models\Facility\Facility;
use App\Models\Media\Media;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'company_id','facility_id','author_id',
        'code','type','state','reported_at','title','summary',
        'payload','media_count','reject_reason',
    ];
    protected $casts = [
        'reported_at' => 'datetime',
        'payload'     => 'array',
    ];

    public function company(){ return $this->belongsTo(Company::class); }
    public function facility(){ return $this->belongsTo(Facility::class); }
    public function author(){ return $this->belongsTo(User::class,'author_id'); }

    public function media(){ return $this->hasMany(Media::class, 'report_id'); }


    public function goqi(){ return $this->hasOne(GoqiReport::class); }
    public function eyecsite(){ return $this->hasOne(EyecsiteReport::class); }
    public function ldar(){ return $this->hasOne(LdarReport::class); }
}
