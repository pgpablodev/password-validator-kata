<?php

namespace Pablo\PasswordValidator\Rules;

use Pablo\PasswordValidator\PasswordRule;

class NumberRule implements PasswordRule
{
    public function passes(string $password): bool
    {
        return (bool) preg_match('/[0-9]/', $password);
    }

    public function errorMessage(): string
    {
        return 'Password must contain a number';
    }
}