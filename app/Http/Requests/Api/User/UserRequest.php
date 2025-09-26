<?php

namespace App\Http\Requests\Api\User;

use App\UserRole;
use Illuminate\Validation\Rule;

class UserRequest extends BaseUserRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $userId = $this->route('user');
        
        return [
            'name' => ['required_without:id', 'string', 'max:255'],
            'email' => [
                'required_without:id', 
                'email', 
                'max:255', 
                Rule::unique('users')->ignore($userId)
            ],
            'password' => ['required_without:id', 'string', 'min:8', 'confirmed'],
            'role' => ['sometimes', 'string', Rule::in(UserRole::values())],
        ];
    }
}