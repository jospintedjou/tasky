<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreUserRequest;
use App\Http\Requests\Api\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Http\Response\ApiResponse;
use App\Services\UserService;
use App\Data\UserData;
use App\Data\UserFilterData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Get all users with optional filters.
     * 
     * @route GET /api/users
     * @middleware auth:sanctum, role:admin
     */
    public function index(Request $request): JsonResponse
    {
        $filters = UserFilterData::from($request->only(['search', 'role', 'email', 'name', 'active']));
        $perPage = $request->get('per_page', 15);

        $users = $this->userService->getAllUsers($filters, true, $perPage);

        return ApiResponse::resource(
            UserResource::collection($users),
            'Users retrieved successfully'
        );
    }

    /**
     * Create a new user.
     * 
     * @route POST /api/users
     * @middleware none (public registration)
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        try {
            $userData = UserData::from($request->validated());
            $user = $this->userService->createUser($userData);

            return ApiResponse::created(
                new UserResource($user),
                'User created successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to create user');
        }
    }

    /**
     * Get a specific user.
     * 
     * @route GET /api/users/{user}
     * @middleware auth:sanctum
     */
    public function show(int $id): JsonResponse
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            return ApiResponse::notFound('User not found');
        }

        return ApiResponse::resource(
            new UserResource($user),
            'User retrieved successfully'
        );
    }

    /**
     * Update a user.
     * 
     * @route PUT/PATCH /api/users/{user}
     * @middleware auth:sanctum, role:admin (or own profile)
     */
    public function update(UpdateUserRequest $request, int $id): JsonResponse
    {
        $authUser = $request->user();
        
        // Check if user can update this profile (admin or own profile)
        if (!$authUser->isAdmin() && $authUser->id !== $id) {
            return ApiResponse::forbidden('You can only update your own profile');
        }

        try {
            $user = $this->userService->getUserById($id);
            
            if (!$user) {
                return ApiResponse::notFound('User not found');
            }

            $userData = UserData::from($request->validated());
            $updated = $this->userService->updateUser($id, $userData);

            if (!$updated) {
                return ApiResponse::error('Failed to update user');
            }

            $updatedUser = $this->userService->getUserById($id);
            
            return ApiResponse::resource(
                new UserResource($updatedUser),
                'User updated successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to update user');
        }
    }

    /**
     * Delete a user.
     * 
     * @route DELETE /api/users/{user}
     * @middleware auth:sanctum, role:admin
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $user = $this->userService->getUserById($id);
            
            if (!$user) {
                return ApiResponse::notFound('User not found');
            }

            $deleted = $this->userService->deleteUser($id);

            if (!$deleted) {
                return ApiResponse::error('Failed to delete user');
            }

            return ApiResponse::success(null, 'User deleted successfully');
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to delete user');
        }
    }

    /**
     * Get users by role.
     * 
     * @route GET /api/users/role/{role}
     * @middleware auth:sanctum, role:admin
     */
    public function getUsersByRole(Request $request, string $role): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        
        try {
            $users = $this->userService->getUsersByRole($role, true, $perPage);

            return ApiResponse::resource(
                UserResource::collection($users),
                "Users with role '{$role}' retrieved successfully"
            );
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to retrieve users by role');
        }
    }

    /**
     * Get current authenticated user profile.
     * 
     * @route GET /api/users/me
     * @middleware auth:sanctum
     */
    public function me(Request $request): JsonResponse
    {
        return ApiResponse::resource(
            new UserResource($request->user()),
            'Profile retrieved successfully'
        );
    }

    /**
     * Update current authenticated user profile.
     * 
     * @route PUT/PATCH /api/users/me
     * @middleware auth:sanctum
     */
    public function updateProfile(UpdateUserRequest $request): JsonResponse
    {
        $userId = $request->user()->id;

        try {
            // Only allow profile fields (exclude role changes)
            $data = $request->only(['name', 'email', 'password']);
            $userData = UserData::from($data);
            
            $updated = $this->userService->updateProfile($userId, $userData);

            if (!$updated) {
                return ApiResponse::error('Failed to update profile');
            }

            $updatedUser = $this->userService->getUserById($userId);
            
            return ApiResponse::resource(
                new UserResource($updatedUser),
                'Profile updated successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::serverError('Failed to update profile');
        }
    }
}