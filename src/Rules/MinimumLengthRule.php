<?php

namespace Pablo\PasswordValidator\Rules;

use Pablo\PasswordValidator\PasswordRule;

class MinimumLengthRule implements PasswordRule
{
    public function __construct(
        private int $minimumLength
    ) {}

    public function passes(string $password): bool
    {
        return strlen($password) > $this->minimumLength;
    }

    public function errorMessage(): string
    {
        return "Password must have more than {$this->minimumLength} characters";
    }
}