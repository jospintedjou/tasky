<?php

namespace App\Services;

use App\Models\User;
use App\UserRole;
use App\Repositories\UserRepository;
use App\Data\UserData;
use App\Data\UserFilterData;
use Illuminate\Support\Facades\Hash;

class UserService extends BaseService
{
    protected UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Get all users with optional filters.
     */
    public function getAllUsers(UserFilterData $filters, bool $paginate = true, int $perPage = 15)
    {
        return $this->userRepository->all($filters->toArray(), $paginate, $perPage);
    }

    /**
     * Get user by ID.
     */
    public function getUserById(int $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    /**
     * Create a new user.
     */
    public function createUser(UserData $userData): User
    {
        $data = $userData->toArray();
        
        // Hash password
        if ($userData->password) {
            $data['password'] = Hash::make($userData->password);
        }

        // Set default role if not provided
        if (!$userData->role) {
            $data['role'] = UserRole::USER->value;
        }

        return $this->userRepository->create($data);
    }

    /**
     * Update user.
     */
    public function updateUser(int $id, UserData $userData): bool
    {
        $data = $userData->toArray();
        
        // Hash password if provided
        if ($userData->password) {
            $data['password'] = Hash::make($userData->password);
        }

        return $this->userRepository->update($id, $data);
    }

    /**
     * Delete user.
     */
    public function deleteUser(int $id): bool
    {
        return $this->userRepository->delete($id);
    }

    /**
     * Get users by role.
     */
    public function getUsersByRole(string $role, bool $paginate = true, int $perPage = 15)
    {
        return $this->userRepository->getByRole($role, $paginate, $perPage);
    }

    /**
     * Update user profile.
     */
    public function updateProfile(int $id, UserData $userData): bool
    {
        return $this->updateUser($id, $userData);
    }
}