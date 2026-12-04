<?php

namespace Pablo\PasswordValidator\Rules;

use Pablo\PasswordValidator\PasswordRule;

class UnderscoreRule implements PasswordRule
{
    public function passes(string $password): bool
    {
        return str_contains($password, '_');
    }

    public function errorMessage(): string
    {
        return 'Password must contain an underscore';
    }
}