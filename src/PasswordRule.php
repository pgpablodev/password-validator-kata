<?php

namespace Pablo\PasswordValidator;

interface PasswordRule
{
    public function passes(string $password): bool;
    public function errorMessage(): string;
}