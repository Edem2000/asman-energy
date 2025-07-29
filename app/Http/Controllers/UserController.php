<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequests\StoreUserRequest;
use App\Http\Requests\UserRequests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Services\UserService;

class UserController extends Controller
{
    use AuthorizesRequests;


    public function __construct(private UserService $userService)
    {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        return response()->json($this->userService->getAllForCurrentUser($request->user()));
    }

    public function show(User $user)
    {
        $this->authorize('view', $user);

        return response()->json($this->userService->getById($user->id));
    }

    public function store(StoreUserRequest $request)
    {
        return response()->json(
            $this->userService->create($request->validated(), $request->user()),
            201
        );
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorize('update', $user);

        return response()->json($this->userService->update($user, $request->validated()));
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        $this->userService->delete($user);
        return response()->json(['message' => 'User deleted']);
    }
}
