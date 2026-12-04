<?php

namespace Pablo\PasswordValidator\Strategies;

use Pablo\PasswordValidator\ValidationStrategy;

class AllRulesMustPassStrategy implements ValidationStrategy
{
    public function isValid(array $errors): bool
    {
        return count($errors) === 0;
    }
}