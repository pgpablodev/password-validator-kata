<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use Pablo\PasswordValidator\PasswordValidator;
use Pablo\PasswordValidator\PasswordValidatorFactory;
use Pablo\PasswordValidator\PasswordValidatorBuilder;
use Pablo\PasswordValidator\Rules\MinimumLengthRule;
use Pablo\PasswordValidator\Rules\UppercaseRule;
use Pablo\PasswordValidator\Rules\LowercaseRule;
use Pablo\PasswordValidator\Rules\NumberRule;
use Pablo\PasswordValidator\Rules\UnderscoreRule;
use Pablo\PasswordValidator\Strategies\AllRulesMustPassStrategy;
use Pablo\PasswordValidator\Strategies\AllowOneFailureStrategy;

class PasswordValidatorTest extends TestCase
{
    private PasswordValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new PasswordValidator([
            new MinimumLengthRule(8),
            new UppercaseRule(),
            new LowercaseRule(),
            new NumberRule(),
            new UnderscoreRule(),
        ]);
    }

    public function test_password_must_have_more_than_eight_characters(): void
    {
        $this->assertFalse($this->validator->isValid('Abc123_'));
    }

    public function test_password_must_contain_an_uppercase_letter(): void
    {
        $this->assertFalse($this->validator->isValid('abcdef123_'));
    }

    public function test_password_must_contain_a_lowercase_letter(): void
    {
        $this->assertFalse($this->validator->isValid('ABCDEFGH1_'));
    }

    public function test_password_must_contain_a_number(): void
    {
        $this->assertFalse($this->validator->isValid('Abcdefghi_'));
    }

    public function test_password_must_contain_an_underscore(): void
    {
        $this->assertFalse($this->validator->isValid('Abcdef123'));
    }

    public function test_password_is_valid_when_all_requirements_are_met(): void
    {
        $this->assertTrue($this->validator->isValid('Abcdef123_'));
    }

    public function test_password_can_be_validated_using_custom_rules(): void
    {
        $validator = new PasswordValidator([
            new MinimumLengthRule(6),
            new UppercaseRule(),
            new LowercaseRule(),
            new NumberRule(),
        ]);

        $this->assertTrue($validator->isValid('Abcdef1'));
    }

    public function test_password_can_be_validated_without_numbers(): void
    {
        $validator = new PasswordValidator([
            new MinimumLengthRule(16),
            new UppercaseRule(),
            new LowercaseRule(),
            new UnderscoreRule(),
        ]);

        $this->assertTrue($validator->isValid('Abcdefghijklmnop_'));
    }

    public function test_password_validation_returns_all_errors(): void
    {
        $validator = PasswordValidatorFactory::createValidation1();

        $errors = $validator->validate('abcdef');

        $this->assertEquals([
            'Password must have more than 8 characters',
            'Password must contain an uppercase letter',
            'Password must contain a number',
            'Password must contain an underscore',
        ], $errors);
    }

    public function test_is_valid_returns_false_when_validation_has_errors(): void
    {
        $validator = PasswordValidatorFactory::createValidation1();
        $this->assertFalse($validator->isValid('abcdef'));
    }

    public function test_is_valid_returns_true_when_validation_has_no_errors(): void
    {
        $validator = PasswordValidatorFactory::createValidation1();
        $this->assertTrue($validator->isValid('Abcdef123_'));
    }

    public function test_mlrule_provides_an_error_message(): void
    {
        $rule = new MinimumLengthRule(8);

        $this->assertEquals(
            'Password must have more than 8 characters',
            $rule->errorMessage()
        );
    }

    public function test_urule_provides_an_error_message(): void
    {
        $rule = new UppercaseRule();

        $this->assertEquals(
            'Password must contain an uppercase letter',
            $rule->errorMessage()
        );
    }

    public function test_lrule_provides_an_error_message(): void
    {
        $rule = new LowercaseRule();

        $this->assertEquals(
            'Password must contain a lowercase letter',
            $rule->errorMessage()
        );
    }

    public function test_nrule_provides_an_error_message(): void
    {
        $rule = new NumberRule();

        $this->assertEquals(
            'Password must contain a number',
            $rule->errorMessage()
        );
    }

    public function test_undrule_provides_an_error_message(): void
    {
        $rule = new UnderscoreRule();

        $this->assertEquals(
            'Password must contain an underscore',
            $rule->errorMessage()
        );
    }

    public function test_password_is_valid_when_only_one_rule_fails(): void
    {
        $validator = (new PasswordValidatorBuilder())
            ->addRule(new MinimumLengthRule(8))
            ->addRule(new UppercaseRule())
            ->addRule(new NumberRule())
            ->addRule(new UnderscoreRule())
            ->setStrategy(new AllowOneFailureStrategy())
            ->build();

        $this->assertTrue($validator->isValid('Abcdef123'));
    }
}