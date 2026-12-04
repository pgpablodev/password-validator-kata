<?php

namespace Pablo\PasswordValidator\Rules;

use Pablo\PasswordValidator\PasswordRule;

class LowercaseRule implements PasswordRule
{
    public function passes(string $password): bool
    {
        return (bool) preg_match('/[a-z]/', $password);
    }

    public function errorMessage(): string
    {
        return 'Password must contain a lowercase letter';
    }
}