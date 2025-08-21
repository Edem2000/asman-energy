<?php

namespace App\Services;

use App\Http\Resources\UserResource;
use App\Models\User\User;
use App\Models\User\UserState;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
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
        $user->login_counter++;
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

    public function sendPasswordResetLink(string $email): void
    {
        $status = Password::sendResetLink(['email' => $email]);

        if ($status !== Password::RESET_LINK_SENT) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }
    }

    public function resetPassword(string $email, string $token, string $newPassword): array
    {
        $user = User::where('email', $email)->where('state', '!=', UserState::Deleted)->first();

        $status = Password::reset(
            [
                'email'                 => $email,
                'token'                 => $token,
                'password'              => $newPassword,
                'password_confirmation' => $newPassword,
            ],
            function (User $u) use ($newPassword, &$user) {
                $u->forceFill([
                    'password'       => Hash::make($newPassword),
                    'remember_token' => Str::random(60),
                    'last_login_at'  => now(),
                ])->save();

                event(new PasswordReset($u));
                $user = $u;
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [trans($status)],
            ]);
        }

        $user->tokens()->delete();
        $token = $user->createToken('password-reset')->plainTextToken;

        return [
            'token' => $token,
            'user' => new UserResource($user),
        ];
    }
}
