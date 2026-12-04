<?php

namespace Pablo\PasswordValidator;

interface ValidationStrategy
{
    public function isValid(array $errors): bool;
}