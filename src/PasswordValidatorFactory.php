<?php

namespace Pablo\PasswordValidator;

use Pablo\PasswordValidator\Rules\MinimumLengthRule;
use Pablo\PasswordValidator\Rules\UppercaseRule;
use Pablo\PasswordValidator\Rules\LowercaseRule;
use Pablo\PasswordValidator\Rules\NumberRule;
use Pablo\PasswordValidator\Rules\UnderscoreRule;
use Pablo\PasswordValidator\Strategies\AllRulesMustPassStrategy;

class PasswordValidatorFactory
{
    public static function createValidation1(): PasswordValidator
    {
        return (new PasswordValidatorBuilder())
            ->addRule(new MinimumLengthRule(8))
            ->addRule(new UppercaseRule())
            ->addRule(new LowercaseRule())
            ->addRule(new NumberRule())
            ->addRule(new UnderscoreRule())
            ->build();
    }

    public static function createValidation2(): PasswordValidator
    {
        return (new PasswordValidatorBuilder())
            ->addRule(new MinimumLengthRule(6))
            ->addRule(new UppercaseRule())
            ->addRule(new LowercaseRule())
            ->addRule(new NumberRule())
            ->build();
    }

    public static function createValidation3(): PasswordValidator
    {
        return (new PasswordValidatorBuilder())
            ->addRule(new MinimumLengthRule(16))
            ->addRule(new UppercaseRule())
            ->addRule(new LowercaseRule())
            ->addRule(new UnderscoreRule())
            ->build();
    }
}