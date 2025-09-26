<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled in controllers/middleware
    }

    /**
     * Get common validation rules.
     */
    protected function commonRules(): array
    {
        return [
            'name' => ['string', 'max:255'],
            'email' => ['email', 'max:255'],
            'password' => ['string', 'min:8'],
            'title' => ['string', 'max:255'],
            'description' => ['string', 'max:1000'],
            'content' => ['string', 'max:1000'],
        ];
    }

    /**
     * Get common validation messages.
     */
    protected function commonMessages(): array
    {
        return [
            'required' => 'The :attribute field is required.',
            'string' => 'The :attribute must be a string.',
            'email' => 'The :attribute must be a valid email address.',
            'unique' => 'The :attribute has already been taken.',
            'exists' => 'The selected :attribute is invalid.',
            'min' => 'The :attribute must be at least :min characters.',
            'max' => 'The :attribute may not be greater than :max characters.',
            'confirmed' => 'The :attribute confirmation does not match.',
            'date' => 'The :attribute is not a valid date.',
            'after' => 'The :attribute must be a date after :date.',
            'after_or_equal' => 'The :attribute must be a date after or equal to :date.',
            'in' => 'The selected :attribute is invalid.',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     */
    abstract public function rules(): array;

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return array_merge($this->commonMessages(), $this->customMessages());
    }

    /**
     * Get custom messages specific to this request.
     */
    protected function customMessages(): array
    {
        return [];
    }

    /**
     * Get rule with required modifier.
     */
    protected function required(array $rules): array
    {
        return array_merge(['required'], $rules);
    }

    /**
     * Get rule with sometimes modifier.
     */
    protected function sometimes(array $rules): array
    {
        return array_merge(['sometimes'], $rules);
    }
}