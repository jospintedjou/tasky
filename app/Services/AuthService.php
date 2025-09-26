<?php

namespace App\Services;

use App\Models\User;
use App\UserRole;
use App\Data\RegisterData;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    /**
     * Register a new user.
     */
    public function register(RegisterData $registerData): User
    {
        $userData = [
            'name' => $registerData->name,
            'email' => $registerData->email,
            'phone' => $registerData->phone,
            'role' => $registerData->role ?? UserRole::USER,
            'password' => Hash::make($registerData->password),
        ];

        return User::create($userData);
    }

    /**
     * Authenticate user and return token.
     */
    public function login(string $email, string $password): ?array
    {
        if (!Auth::attempt(['email' => $email, 'password' => $password])) {
            return null;
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    /**
     * Logout user (revoke all tokens).
     */
    public function logout(User $user): void
    {
        $user->tokens()->delete();
    }

    /**
     * Get authenticated user profile.
     */
    public function getProfile(): ?User
    {
        return Auth::user();
    }
}