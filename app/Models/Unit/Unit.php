<?php

namespace App\Models\Unit;

use App\Models\Company\Company;
use App\Models\Facility\Facility;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'facility_id',
        'code',
        'name',
        'description',
        'type',
        'state',
        'installation_date',
        'material',
        'max_leakage_speed_value',
        'max_leakage_speed_unit',
        'max_methane_level_value',
        'max_methane_level_unit',
        'photo_url',
        'created_by',
    ];

    protected $casts = [
        'installation_date' => 'date',
        'max_leakage_speed_value' => 'decimal:3',
        'max_methane_level_value' => 'decimal:3',
    ];

    // Relations
    public function company()  { return $this->belongsTo(Company::class); }
    public function facility() { return $this->belongsTo(Facility::class); }
    public function creator()  { return $this->belongsTo(User::class, 'created_by'); }

    // Scopes
    public function scopeFilter($q, array $filters)
    {
        return $q
            ->when($filters['company_id'] ?? null, fn($qq,$v) => $qq->where('company_id', $v))
            ->when($filters['facility_id'] ?? null, fn($qq,$v) => $qq->where('facility_id', $v))
            ->when($filters['type'] ?? null, fn($qq,$v) => $qq->where('type', $v))
            ->when($filters['statee'] ?? null, fn($qq,$v) => $qq->where('statee', $v))
            ->when($filters['search'] ?? null, fn($qq,$v) => $qq->where('name','like',"%{$v}%"));
    }
}
