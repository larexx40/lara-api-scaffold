<?php

namespace App\Http\Requests\User\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => ['required', 'string', Password::min(6)->numbers()->mixedCase()->symbols()],
            'gender' => 'nullable|in:male,female,other',
            'birthday' => 'nullable|date',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'phone_number' => 'nullable|string|max:15|regex:/^\+?[0-9]{7,15}$/',
            'profile_picture' => 'nullable|url',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email already exist.',
            'phone_number.regex' => 'The phone number must be a valid international format.',
            'password.min' => 'Password must be at least 6 characters long.',
            'password.numbers' => 'Password must include at least one number.',
            'password.mixed_case' => 'Password must include both uppercase and lowercase letters.',
            'password.symbols' => 'Password must include at least one special character.',
        ];
    }
}
