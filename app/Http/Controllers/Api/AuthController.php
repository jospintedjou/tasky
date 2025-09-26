<?php

namespace App\Http\Controllers\Api;

use App\Data\LoginData;
use App\Data\RegisterData;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Response\ApiResponse;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * Register a new user.
     * 
     * @route POST /api/auth/register
     * @middleware guest
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $data = RegisterData::from($request->validated());

            $user = User::create([
                'name' => $data->name,
                'email' => $data->email,
                'phone' => $data->phone,
                'role' => $data->role,
                'password' => Hash::make($data->password),
            ]);

            $token = $user->createToken('auth-token')->plainTextToken;

            Log::info('User registered successfully', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role->value,
            ]);

            return ApiResponse::created([
                'user' => new UserResource($user),
                'token' => $token,
                'token_type' => 'Bearer',
            ], 'User registered successfully');

        } catch (\Exception $e) {
            Log::error('Registration failed', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'trace' => $e->getTrace(),
            ]);

            return ApiResponse::serverError('Registration failed');
        }
    }

    /**
     * Login user.
     * 
     * @route POST /api/auth/login
     * @middleware guest
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $data = LoginData::from($request->validated());

            if (!Auth::attempt(['email' => $data->email, 'password' => $data->password])) {
                return ApiResponse::unauthorized('Invalid credentials');
            }

            $user = Auth::user();
            $token = $user->createToken('auth-token')->plainTextToken;

            Log::info('User logged in successfully', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);

            return ApiResponse::success([
                'user' => new UserResource($user),
                'token' => $token,
                'token_type' => 'Bearer',
            ], 'Login successful');

        } catch (\Exception $e) {
            Log::error('Login failed', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'trace' => $e->getTrace(),
            ]);

            return ApiResponse::serverError('Login failed');
        }
    }

    /**
     * Logout user.
     * 
     * @route POST /api/auth/logout
     * @middleware auth:sanctum
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            // Revoke current token
            $request->user()->tokens()->delete();

            Log::info('User logged out successfully', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);

            return ApiResponse::success(null, 'Logged out successfully');

        } catch (\Exception $e) {
            Log::error('Logout failed', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'trace' => $e->getTrace(),
            ]);

            return ApiResponse::serverError('Logout failed');
        }
    }

    /**
     * Get authenticated user profile.
     * 
     * @route GET /api/auth/profile
     * @middleware auth:sanctum
     */
    public function profile(Request $request): JsonResponse
    {
        try {
            $user = $request->user();

            return ApiResponse::resource(
                new UserResource($user),
                'Profile retrieved successfully'
            );

        } catch (\Exception $e) {
            Log::error('Profile retrieval failed', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'trace' => $e->getTrace(),
            ]);

            return ApiResponse::serverError('Failed to retrieve profile');
        }
    }
}
