<?php

namespace Pablo\PasswordValidator\Strategies;

use Pablo\PasswordValidator\ValidationStrategy;

class AllowOneFailureStrategy implements ValidationStrategy
{
    public function isValid(array $errors): bool
    {
        return count($errors) <= 1;
    }
}