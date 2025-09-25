<?php

namespace App\Services;

use App\Models\Company\Company;
use App\Models\Company\CompanyState;
use App\Models\User\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class CompanyAssignmentService
{
    public function assignOne(User $actor, User $target, string $companyId): User
    {
        if ($actor->cannot('assignCompany', $target)) {
            abort(403, 'Access denied');
        }

        // Админ может оперировать только своими компаниями
        if ($actor->hasRole('admin')) {
            $allowed = $actor->companies()->pluck('companies.id')->all();
            if (!in_array($companyId, $allowed, true)) {
                abort(403, 'Access denied for the requested company.');
            }
        }

        DB::transaction(function () use ($actor, $target, $companyId) {
            $target->companies()->syncWithoutDetaching([
                $companyId => ['assigned_by' => $actor->id],
            ]);
        });

        $target->companies()->pluck('companies.id')->all();

        return $target->load(['companies']);
    }

    public function unassignOne(User $actor, User $target, string $companyId): User
    {
        if ($actor->cannot('unassignCompany', $target)) {
            abort(403, 'Access denied');
        }

        if ($actor->hasRole('admin')) {
            $allowed = $actor->companies()->pluck('companies.id')->all();
            if (!in_array($companyId, $allowed, true)) {
                abort(403, 'Access denied for the requested company.');
            }
        }

        DB::transaction(function () use ($target, $companyId) {
            $target->companies()->detach($companyId);
        });

        $target->companies()->pluck('companies.id')->all();

        return $target->load(['companies']);
    }
}

