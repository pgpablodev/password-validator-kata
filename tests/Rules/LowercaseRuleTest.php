<?php

namespace Pablo\PasswordValidator\Tests\Rules;

use PHPUnit\Framework\TestCase;
use Pablo\PasswordValidator\Rules\LowercaseRule;

class LowercaseRuleTest extends TestCase
{
    public function test_password_must_contain_a_lowercase_letter(): void
    {
        $rule = new LowercaseRule();

        $this->assertFalse($rule->passes('ABCDEFG123'));
    }

    public function test_password_passes_when_contains_a_lowercase_letter(): void
    {
        $rule = new LowercaseRule();

        $this->assertTrue($rule->passes('Abcdef123'));
    }
}