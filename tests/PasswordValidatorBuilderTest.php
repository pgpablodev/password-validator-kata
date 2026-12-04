<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Pablo\PasswordValidator\PasswordValidatorBuilder;
use Pablo\PasswordValidator\Rules\MinimumLengthRule;
use Pablo\PasswordValidator\Rules\UppercaseRule;
use Pablo\PasswordValidator\Rules\LowercaseRule;
use Pablo\PasswordValidator\Rules\NumberRule;

class PasswordValidatorBuilderTest extends TestCase{
    public function test_builder_creates_validator_with_configured_rules(): void{
        $validator = (new PasswordValidatorBuilder())
            ->addRule(new MinimumLengthRule(6))
            ->addRule(new UppercaseRule())
            ->addRule(new LowercaseRule())
            ->addRule(new NumberRule())
            ->build();

        $this->assertTrue($validator->isValid('Abcdef1'));
    }
}