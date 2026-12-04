<?php

namespace Tests\Strategies;

use PHPUnit\Framework\TestCase;
use Pablo\PasswordValidator\Strategies\AllowOneFailureStrategy;

class AllowOneFailureStrategyTest extends TestCase
{
    public function test_password_is_valid_when_no_rules_fail(): void
    {
        $strategy = new AllowOneFailureStrategy();

        $this->assertTrue($strategy->isValid([]));
    }

    public function test_password_is_valid_when_one_rule_fails(): void
    {
        $strategy = new AllowOneFailureStrategy();

        $this->assertTrue($strategy->isValid([
            'Password must contain an underscore',
        ]));
    }

    public function test_password_is_invalid_when_more_than_one_rule_fails(): void
    {
        $strategy = new AllowOneFailureStrategy();

        $this->assertFalse($strategy->isValid([
            'Password must contain an underscore',
            'Password must contain a number',
        ]));
    }
}