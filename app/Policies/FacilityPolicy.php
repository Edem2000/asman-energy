<?php
namespace App\Policies;


use App\Models\Facility\Facility;
use App\Models\Media\Media;
use App\Models\User\User;
use App\Utils\CompanyAccess;

class FacilityPolicy
{
    public function view(User $actor, Facility $facility): bool
    {
        return $actor->hasRole('superadmin')
            || CompanyAccess::forOne($actor, $facility->company_id);
    }

    public function create(User $actor): bool
    {
        // оператору создавать нельзя
        return $actor->hasRole('superadmin') || $actor->hasRole('admin');
    }

    public function update(User $actor, Facility $facility): bool
    {
        if ($actor->hasRole('superadmin')) return true;
        if (!$actor->hasRole('admin')) return false;

        return CompanyAccess::forOne($actor, $facility->company_id);
    }

    public function delete(User $actor, Facility $facility): bool
    {
        return $this->update($actor, $facility);
    }
}
