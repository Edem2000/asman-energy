<?php

namespace App\Models\Company;

use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property string $name
 * @property string $description
 * @property string $address
 * @property string $state
 * @property int|null $created_by
 */
class Company extends Model
{
    protected $fillable = [
        'name',
        'description',
        'address',
        'state',
        'created_by',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function admin(): ?User
    {
        return $this->users()
            ->whereHas('roles', fn($q) => $q->where('name', 'admin'))
            ->first();
    }

    public function operators(): HasMany
    {
        return $this->users()
            ->whereHas('roles', fn($q) => $q->where('name', 'operator'));
    }

}
