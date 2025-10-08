<?php
namespace App\Policies;


use App\Models\Unit\Unit;
use App\Models\Media\Media;
use App\Models\User\User;
use App\Utils\CompanyAccess;

class UnitPolicy
{
    public function view(User $actor, Unit $unit): bool
    {
        return $actor->hasRole('superadmin')
            || CompanyAccess::forOne($actor, $unit->company_id);
    }

    public function create(User $actor): bool
    {
        // оператору создавать нельзя
        return $actor->hasRole('superadmin') || $actor->hasRole('admin');
    }

    public function update(User $actor, Unit $unit): bool
    {
        if ($actor->hasRole('superadmin')) return true;
        if (!$actor->hasRole('admin')) return false;

        return CompanyAccess::forOne($actor, $unit->company_id);
    }

    public function delete(User $actor, Unit $unit): bool
    {
        return $this->update($actor, $unit);
    }
}
