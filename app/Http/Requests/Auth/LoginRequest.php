<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'matric_no' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        // This is no longer used in AJAX flow — we handle it in controller
    }

    /**
     * Custom messages
     */
    public function messages(): array
    {
        return [
            'matric_no.required' => 'Matric number is required.',
            'matric_no.max' => 'Matric number must not exceed 20 characters.',
            'password.required' => 'Password is required.',
        ];
    }
}