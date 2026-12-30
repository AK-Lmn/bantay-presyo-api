<?php

namespace App\Http\Requests;

use App\Rules\BcryptLength;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc,filter', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8), new BcryptLength],
            'password_confirmation' => ['required', 'string'],
            'device_name' => ['sometimes', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return [
            'name' => ['description' => 'Display name.', 'example' => 'Maria Santos'],
            'email' => ['example' => 'maria@example.com'],
            'password' => ['description' => 'At least 8 characters and at most 72 bytes.', 'example' => 'correct-horse'],
            'password_confirmation' => ['description' => 'The same password again.', 'example' => 'correct-horse'],
            'device_name' => ['description' => 'Label for the token. Defaults to `api`.', 'example' => 'laptop'],
        ];
    }
}
