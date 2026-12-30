<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Bcrypt ignores everything after 72 bytes, so longer passwords are weaker than they look.
 */
class BcryptLength implements ValidationRule
{
    private const MAX_BYTES = 72;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && strlen($value) > self::MAX_BYTES) {
            $fail('The :attribute may not be longer than '.self::MAX_BYTES.' bytes.');
        }
    }
}
