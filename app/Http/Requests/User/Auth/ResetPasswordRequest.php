<?php

namespace App\Http\Requests\User\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rule;

class ResetPasswordRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', Rule::exists('users', 'email')],
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'string', Password::min(6)->numbers()->mixedCase()->symbols()],
        ];
    }

    public function messages()
    {
        return [
            'email.exists' => 'Account with email does not exist.',
            'password.min' => 'Password must be at least 6 characters long.',
            'password.numbers' => 'Password must include at least one number.',
            'password.mixed_case' => 'Password must include both uppercase and lowercase letters.',
            'password.symbols' => 'Password must include at least one special character.',
        ];
    }
}
