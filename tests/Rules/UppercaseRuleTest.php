<?php

namespace Pablo\PasswordValidator\Tests\Rules;

use PHPUnit\Framework\TestCase;
use Pablo\PasswordValidator\Rules\UppercaseRule;

class UppercaseRuleTest extends TestCase
{
    public function test_password_must_contain_an_uppercase_letter(): void
    {
        $rule = new UppercaseRule();

        $this->assertFalse($rule->passes('abcdef123'));
    }

    public function test_password_passes_when_contains_an_uppercase_letter(): void
    {
        $rule = new UppercaseRule();

        $this->assertTrue($rule->passes('Abcdef123'));
    }
}