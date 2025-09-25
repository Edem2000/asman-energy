<?php
namespace App\Policies;


use App\Models\User\User;

class UserPolicy
{

    public function viewAny(User $currentUser): bool
    {
        // Суперадмин видит всех
        if ($currentUser->hasRole('superadmin')) {
            return true;
        }

        // Админ видит только пользователей своей компании
        return $currentUser->hasRole('admin');
    }

    public function view(User $currentUser, User $targetUser): bool
    {
        return $this->canAccess($currentUser, $targetUser);
    }

    public function update(User $currentUser, User $targetUser): bool
    {
        return $this->canAccess($currentUser, $targetUser);
    }

    public function delete(User $currentUser, User $targetUser): bool
    {
        return $this->canAccess($currentUser, $targetUser);
    }

    private function canAccess(User $currentUser, User $targetUser): bool
    {
        // супер-админ может всё
        if ($currentUser->hasRole('superadmin')) {
            return true;
        }

        // админ может управлять только операторами, с которыми пересекается по компаниям
        return count(array_intersect($currentUser->companyIds(), $targetUser->companyIds())) > 0;
    }

    public function assignCompany(User $actor, User $target): bool
    {
        if ($actor->hasRole('superadmin')) return true;
        return $actor->hasRole('admin') && $target->hasRole('operator');
    }

    public function unassignCompany(User $actor, User $target): bool
    {
        return $this->assignCompany($actor, $target);
    }
}
