<?php

namespace Pablo\PasswordValidator;
use Pablo\PasswordValidator\Strategies\AllRulesMustPassStrategy;
use Pablo\PasswordValidator\Strategies\AllowOneFailureStrategy;

class PasswordValidatorBuilder
{
    private array $rules = [];

    private ValidationStrategy $strategy;

    public function __construct()
    {
        $this->strategy = new AllRulesMustPassStrategy();
    }

    public function addRule(PasswordRule $rule): self
    {
        $this->rules[] = $rule;

        return $this;
    }

    public function setStrategy(ValidationStrategy $strategy): self
    {
        $this->strategy = $strategy;

        return $this;
    }

    public function build(): PasswordValidator
    {
        return new PasswordValidator($this->rules, $this->strategy);
    }
}