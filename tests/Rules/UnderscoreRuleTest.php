<?php

namespace Tests\Rules;

use PHPUnit\Framework\TestCase;
use Pablo\PasswordValidator\Rules\UnderscoreRule;

class UnderscoreRuleTest extends TestCase
{
    public function test_password_must_contain_an_underscore(): void
    {
        $rule = new UnderscoreRule();

        $this->assertFalse($rule->passes('Abcdef123'));
    }

    public function test_password_passes_when_contains_an_underscore(): void
    {
        $rule = new UnderscoreRule();

        $this->assertTrue($rule->passes('Abcdef_123'));
    }
}