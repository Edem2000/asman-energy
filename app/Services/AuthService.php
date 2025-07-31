<?php

namespace App\Services;

use App\Http\Resources\UserResource;
use App\Models\User\User;
use App\Models\User\UserState;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AuthService
{
    public function register(array $data): string
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        $user->syncRoles('operator');

        return $user->createToken('api-token')->plainTextToken;
    }

    public function login(array $data): array
    {
        $user = User::where('email', $data['email'])->where('state', '!=', UserState::Deleted)->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        $user->last_login_at = date('Y-m-d H:i:s');
        $user->save();

        $token = $user->createToken('api-token')->plainTextToken;
        return [
            'token' => $token,
            'user' => new UserResource($user),
        ];
    }

    public function changePassword(User $user, string $currentPassword, string $newPassword): void
    {
        if (!Hash::check($currentPassword, $user->password)) {
            throw new HttpException(403, 'Current password is incorrect');
        }

        $user->password = bcrypt($newPassword);
        $user->save();
    }
}
