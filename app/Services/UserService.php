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

        $query = User::with('roles', 'company');

        if ($user->hasRole('superadmin')) {
            if($request->filled('company_id')) {
                $companyId = (int) $request->input('company_id');
                $query->where('company_id', $companyId);
            }
            if ($request->filled('role')) {
                $role = (string) $request->input('role');
                $query->whereHas('roles', fn($q) => $q->where('name', $role));
            }
            $users = $query->paginate($perPage);
        } elseif ($user->hasRole('admin')) {
            $users = $query
                ->where('company_id', $user->company_id)
                ->whereHas('roles', fn($q) => $q->where('name', 'operator'))
                ->paginate($perPage);
        } else {
            // Оператор не должен видеть других пользователей
            $users = collect();
        }

        return $users;
    }

    public function getAll(): \Illuminate\Support\Collection
    {
        return User::with('roles', 'company')->get();
    }

    public function getById(int $id): User
    {
        return User::with('roles', 'company')->findOrFail($id);
    }

    public function create(array $data, User $creator): User
    {
        $role = $data['role'];

        // Ограничения по ролям
        if ($creator->hasRole('admin') && $role !== 'operator') {
            throw new \Exception('Администратор может создавать только операторов');
        }

        // Ограничения по company_id
        if ($creator->hasRole('admin')) {
            $data['company_id'] = $creator->company_id;
        }

        $user = User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'middle_name' => $data['middle_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'company_id' => $data['company_id'] ?? null,
            'password' => Hash::make($data['password']),
            'created_by' => $creator->id,
        ]);

        $user->assignRole($role);

        return $user->load('roles', 'company');
    }


    public function update(User $user, array $data, User $creator): User
    {
        $role = $data['role'];

        // Ограничения по ролям
        if ($creator->hasRole('admin') && $role !== 'operator') {
            throw new \Exception('Администратор может создавать только операторов');
        }

        // Ограничения по company_id
        if ($creator->hasRole('admin')) {
            $data['company_id'] = $creator->company_id;
        }

        $user->update([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'middle_name' => $data['middle_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'company_id' => $data['company_id'] ?? null,
        ]);

        if (!empty($data['password'])) {
            $user->update(['password' => Hash::make($data['password'])]);
        }

        if (!empty($data['role'])) {
            $user->syncRoles([$data['role']]);
        }

        return $user->load('roles', 'company');
    }

    public function delete(User $user): void
    {
        $user->state = UserState::Deleted;
        $user->save();
    }
}

