<?php

namespace App\Http\Requests\User\Auth;

use App\Enums\OtpReason;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewOtpRequest extends FormRequest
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
            'reason'=>['required', Rule::in(OtpReason::values())],
        ];
    }

    public function messages()
    {
        return [
            'email.exists' => 'Account with email does not exist.',
            'reason.in' => 'Invalid reason provided. Allowed reasons: ' . implode(', ', OtpReason::publicValues()),
        ];
    }
}
