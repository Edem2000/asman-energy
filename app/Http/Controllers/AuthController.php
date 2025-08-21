<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequests\ChangePasswordRequest;
use App\Http\Requests\AuthRequests\ForgotPasswordRequest;
use App\Http\Requests\AuthRequests\LoginRequest;
use App\Http\Requests\AuthRequests\ResetPasswordRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\ForgotPasswordSuccessResource;
use App\Http\Resources\ResetPasswordSuccessResource;
use App\Http\Resources\UserResource;
use App\Models\User\User;
use App\Models\User\UserState;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService) {}

    public function register(RegisterRequest $request)
    {
        $token = $this->authService->register($request->validated());
        return response()->json(['token' => $token], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated());
        return response()->json($result);
    }

    public function me(Request $request)
    {
        return new UserResource($request->user());
    }

    public function changePassword(ChangePasswordRequest $request, AuthService $authService): JsonResponse
    {
        $authService->changePassword(
            $request->user(),
            $request->input('current_password'),
            $request->input('new_password')
        );

        return response()->json(['message' => 'Password changed successfully']);
    }

    public function sendResetLink(ForgotPasswordRequest $request): ForgotPasswordSuccessResource
    {
        $this->authService->sendPasswordResetLink($request->validated('email'));

        return new ForgotPasswordSuccessResource(null);
    }

    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $data = $request->validated();

        $result = $this->authService->resetPassword(
            $data['email'],
            $data['token'],
            $data['password']
        );

        return response()->json($result);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }
}
