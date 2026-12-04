<?php

namespace Pablo\PasswordValidator;
use Pablo\PasswordValidator\Strategies\AllRulesMustPassStrategy;
use Pablo\PasswordValidator\Strategies\AllowOneFailureStrategy;

class PasswordValidator{
    private ValidationStrategy $strategy;
    
    public function __construct(
        private array $rules,
        ?ValidationStrategy $strategy = null
    ) {
        $this->strategy = $strategy ?? new AllRulesMustPassStrategy();
    }

    public function isValid(string $password): bool
    {
        return $this->strategy->isValid($this->validate($password));
    }

    public function validate(string $password): array
    {
        $errors = [];

        foreach ($this->rules as $rule) {
            if (!$rule->passes($password)) {
                $errors[] = $rule->errorMessage();
            }
        }

        return $errors;
    }
}