<?php

namespace App\Policies;


use App\Models\Inspection\Inspection;
use App\Models\User\User;
use App\Utils\CompanyAccess;

class InspectionPolicy
{
    public function viewAny(User $u): bool
    {
        return $u->hasRole('superadmin') || $u->hasRole('admin') || $u->hasRole('operator');
    }

    public function view(User $u, Inspection $i): bool
    {
        return $u->hasRole('superadmin') || CompanyAccess::forOne($u, $i->company_id);
    }

    public function create(User $u): bool
    {
        return $u->hasRole('superadmin') || $u->hasRole('admin');
    }

    public function update(User $u, Inspection $i): bool
    {
        if ($u->hasRole('superadmin')) return true;
        if (!$u->hasRole('admin')) return false;
        return CompanyAccess::forOne($u, $i->company_id);
    }

    public function delete(User $u, Inspection $i): bool
    {
        return $this->update($u, $i);
    }
}
