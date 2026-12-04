<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Pablo\PasswordValidator\PasswordValidatorFactory;

class PasswordValidatorFactoryTest extends TestCase
{
    public function test_validation_one_has_its_expected_rules(): void
    {
        $validator = PasswordValidatorFactory::createValidation1();

        $this->assertTrue($validator->isValid('Abcdef123_'));
        $this->assertFalse($validator->isValid('Abcdef123'));
    }

    public function test_validation_two_does_not_require_an_underscore(): void
    {
        $validator = PasswordValidatorFactory::createValidation2();

        $this->assertTrue($validator->isValid('Abcdef1'));
        $this->assertFalse($validator->isValid('Abcde1'));
    }

    public function test_validation_three_does_not_require_a_number(): void
    {
        $validator = PasswordValidatorFactory::createValidation3();

        $this->assertTrue($validator->isValid('Abcdefghijklmnop_'));
        $this->assertFalse($validator->isValid('Abcdefghijklmn_'));
    }
}