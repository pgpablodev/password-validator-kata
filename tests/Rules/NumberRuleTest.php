<?php

namespace Tests\Rules;

use PHPUnit\Framework\TestCase;
use Pablo\PasswordValidator\Rules\NumberRule;

class NumberRuleTest extends TestCase
{
    public function test_password_must_contain_a_number(): void
    {
        $rule = new NumberRule();

        $this->assertFalse($rule->passes('Abcdefghi'));
    }

    public function test_password_passes_when_contains_a_number(): void
    {
        $rule = new NumberRule();

        $this->assertTrue($rule->passes('Abcdefgh1'));
    }
}