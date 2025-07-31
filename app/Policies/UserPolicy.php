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
        // Суперадмин может всё
        if ($currentUser->hasRole('superadmin')) {
            return true;
        }

        // Админ может управлять только своими операторами
        return $currentUser->hasRole('admin') &&
            $targetUser->hasRole('operator') &&
            $currentUser->company_id === $targetUser->company_id;
    }
}
