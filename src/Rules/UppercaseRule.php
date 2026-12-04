<?php

namespace Pablo\PasswordValidator\Rules;

use Pablo\PasswordValidator\PasswordRule;

class UppercaseRule implements PasswordRule
{
    public function passes(string $password): bool
    {
        return (bool) preg_match('/[A-Z]/', $password);
    }

    public function errorMessage(): string
    {
        return 'Password must contain an uppercase letter';
    }
}