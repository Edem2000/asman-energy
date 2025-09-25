<?php

namespace App\Services;

use App\Models\Company\Company;
use App\Models\Company\CompanyState;
use App\Models\User\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class CompanyService
{
    public function getAllForCurrentUser(Request $request)
    {
        $user = $request->user();
        $perPage = $request->query('limit', 10);

        $query = Company::with('users')->where('state', '!=', CompanyState::Deleted);

        // суперадмин — видит всё
        if (!$user->hasRole('superadmin')) {
            $query->whereIn('id', $user->companyIds());
        }

        return $query->paginate($perPage);
    }

    public function getAll(): \Illuminate\Support\Collection
    {
        return Company::with('users')->get();
    }

    public function getById(int $id): Company
    {
        return Company::with('users')->findOrFail($id);
    }

    public function create(array $data, User $creator): Company
    {
        $company = Company::create([
            'name' => $data['name'],
            'type' => $data['type'],
            'description' => $data['description'],
            'address' => $data['address'],
            'website' => $data['website'],
            'establishment_year' => $data['establishment_year'],
            'created_by' => $creator->id,
        ]);

        return $company->load('users');
    }


    public function update(Company $company, array $data): Company
    {
        $company->update([
            'name' => $data['name'],
            'type' => $data['type'],
            'description' => $data['description'],
            'address' => $data['address'],
            'website' => $data['website'],
            'establishment_year' => $data['establishment_year'],
        ]);

        return $company->load('users');
    }

    public function delete(Company $company): void
    {
        $company->state = CompanyState::Deleted;
        $company->save();
    }
}

