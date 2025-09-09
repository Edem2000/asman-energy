<?php

namespace App\Models\Facility;

use App\Models\Company\Company;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


/**
 * @property int $id
 * @property string $name
 * @property string $type
 * @property int $company_id
 * @property string $description
 * @property string $photo
 * @property string $location
 * @property string $coordinates
 * @property string $installation_date
 * @property string $material
 * @property string $max_leakage_speed
 * @property string $max_methane_level
 * @property string $state
 * @property string $code
 * @property int|null $created_by
 */
class Facility extends Model
{
    use HasFactory;

    protected $table = 'facilities';

    protected $fillable = [
        'name',
        'type',
        'company_id',
        'description',
        'photo',
        'location',
        'coordinates',
        'installation_date',
        'material',
        'max_leakage_speed',
        'max_methane_level',
        'state',
        'code',
        'created_by',
    ];

    protected $casts = [
        'installation_date' => 'date',
        'max_leakage_speed' => 'float',
        'max_methane_level' => 'float',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
