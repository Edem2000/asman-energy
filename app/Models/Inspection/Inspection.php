<?php

namespace App\Models\Inspection;

use App\Models\Company\Company;
use App\Models\Facility\Facility;
use App\Models\Report;
use App\Models\Unit\Unit;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inspection extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id','facility_id','unit_id',
        'scheduled_at','status','assigned_by','notes',
        'report_id','completed_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];


    public function company()   { return $this->belongsTo(Company::class); }
    public function facility()  { return $this->belongsTo(Facility::class); }
    public function unit()      { return $this->belongsTo(Unit::class); }
    public function assignees() { return $this->belongsToMany(User::class, 'inspection_assignees'); }
    public function assigner()  { return $this->belongsTo(User::class, 'assigned_by'); }
    public function report()    { return $this->belongsTo(Report::class); }
}
