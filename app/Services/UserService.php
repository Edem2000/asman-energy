<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function getAllForCurrentUser(User $user): Collection
    {
        if ($user->hasRole('superadmin')) {
            return User::with('roles', 'company')->get();
        }

        if ($user->hasRole('admin')) {
            return User::with('roles', 'company')
                ->where('company_id', $user->company_id)
                ->whereHas('roles', fn($q) => $q->where('name', 'operator'))
                ->get();
        }

        return collect(); // Оператор ничего не получает
    }

    public function getAll(): \Illuminate\Support\Collection
    {
        return User::with('roles', 'company')->get();
    }

    public function getById(int $id): ?User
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
            'name' => $data['name'],
            'email' => $data['email'],
            'company_id' => $data['company_id'] ?? null,
            'password' => Hash::make($data['password']),
        ]);

        $user->assignRole($role);

        return $user->load('roles', 'company');
    }


    public function update(User $user, array $data): User
    {
        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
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
        $user->delete();
    }
}

