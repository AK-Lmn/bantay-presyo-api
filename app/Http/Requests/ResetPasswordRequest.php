<?php

namespace App\Http\Requests;

use App\Rules\BcryptLength;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ResetPasswordRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8), new BcryptLength],
            'password_confirmation' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return [
            'token' => ['description' => 'Token from the reset link.', 'example' => 'abc123'],
            'email' => ['example' => 'maria@example.com'],
            'password' => ['description' => 'At least 8 characters and at most 72 bytes.', 'example' => 'correct-horse'],
            'password_confirmation' => ['description' => 'The same password again.', 'example' => 'correct-horse'],
        ];
    }
}
