<?php

namespace App\Services;

use App\Models\User\User;
use App\Models\User\UserState;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UserService
{
    public function getAllForCurrentUser(Request $request)
    {
        $user = $request->user();
        $perPage = $request->query('limit', 10);

        $query = User::with('roles', 'companies');

        if ($user->hasRole('superadmin')) {
            if($request->filled('company_id')) {
                $companyId = (int) $request->input('company_id');
                $query->whereHas('companies', fn($c) => $c->where('companies.id', $companyId));
            }
            if ($request->filled('role')) {
                $role = (string) $request->input('role');
                $query->whereHas('roles', fn($q) => $q->where('name', $role));
            }
            $users = $query->distinct()->paginate($perPage);
        } elseif ($user->hasRole('admin')) {

            $actorCompanyIds = $user->companyIds();

            if ($request->filled('company_id')) {
                $companyId = (int) $request->input('company_id');
                if (!in_array($companyId, $actorCompanyIds, true)) {
                    abort(403, 'Access denied for the requested company.');
                }
                $actorCompanyIds = [$companyId];
            }
            $users = $query
                ->whereHas('companies', fn($c) => $c->whereIn('companies.id', $actorCompanyIds))
                ->whereHas('roles', fn($q) => $q->where('name', 'operator'))
                ->distinct()
                ->paginate($perPage);
        } else {
            // Оператор не должен видеть других пользователей
            $users = collect();
        }

        return $users;
    }

    public function getAll(): \Illuminate\Support\Collection
    {
        return User::with('roles', 'companies')->get();
    }

    public function getById(int $id): User
    {
        return User::with('roles', 'companies')->findOrFail($id);
    }

    public function create(array $data, User $creator): User
    {
        $role = $data['role'];

        // Ограничения по ролям
        if ($creator->hasRole('admin') && $role !== 'operator') {
            throw new \Exception('Администратор может создавать только операторов');
        }


        $user = User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'middle_name' => $data['middle_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'created_by' => $creator->id,
        ]);

        $user->assignRole($role);

        return $user->load('roles');
    }


    public function update(User $user, array $data, User $creator): User
    {
        $role = $data['role'];

        // Ограничения по ролям
        if ($creator->hasRole('admin') && $role !== 'operator') {
            throw new \Exception('Администратор может создавать только операторов');
        }

        $user->update([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'middle_name' => $data['middle_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ]);

        if (!empty($data['password'])) {
            $user->update(['password' => Hash::make($data['password'])]);
        }

        if (!empty($data['role'])) {
            $user->syncRoles([$data['role']]);
        }

        return $user->load('roles');
    }

    public function delete(User $user): void
    {
        $user->state = UserState::Deleted;
        $user->save();
    }
}

