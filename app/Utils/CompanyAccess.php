<?php

namespace App\Utils;

use App\Models\User\User;

class CompanyAccess
{
    /**
     * Проверяет, есть ли пересечение компаний у пользователя с заданным набором company_id.
     *
     * @param User $actor              Текущий пользователь
     * @param string[] $targetCompanyIds Массив UUID компаний, к которым относится сущность
     */
    public static function intersects(User $actor, array $targetCompanyIds): bool
    {
        if ($actor->hasRole('superadmin')) {
            return true;
        }

        if (empty($targetCompanyIds)) {
            return false;
        }

        $actorIds = $actor->companies()->pluck('companies.id')->all();
        return count(array_intersect($actorIds, $targetCompanyIds)) > 0;
    }

    /**
     * Упрощённая проверка для одной компании.
     */
    public static function forOne(User $actor, ?string $companyId): bool
    {
        return $companyId && self::intersects($actor, [$companyId]);
    }
}
