<?php

namespace App\Models\Report;

use Illuminate\Database\Eloquent\Model;

class LdarReport extends Model
{
    protected $fillable = [
        'report_id','leaks_found','leaks_fixed','total_cost','work_date','next_inspection_date',
        'contractor','technicians','materials_used','notes'
    ];
    protected $casts = [
        'total_cost'=>'decimal:2',
        'work_date'=>'date',
        'next_inspection_date'=>'date',
        'technicians'=>'array',
        'materials_used'=>'array',
    ];

    public function report(){ return $this->belongsTo(Report::class); }
}
