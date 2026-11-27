<?php

namespace Tests\Unit;

use App\Services\SmartUtility;
use PHPUnit\Framework\TestCase;

class SmartUtilityTest extends TestCase
{
    public function test_benefit_scores_are_normalized_using_the_fixed_questionnaire_scale(): void
    {
        $this->assertSame(0.0, SmartUtility::calculate(1, false, 1, 5));
        $this->assertSame(0.5, SmartUtility::calculate(3, false, 1, 5));
        $this->assertSame(1.0, SmartUtility::calculate(5, false, 1, 5));
    }

    public function test_cost_scores_are_normalized_in_reverse(): void
    {
        $this->assertSame(1.0, SmartUtility::calculate(1, true, 1, 5));
        $this->assertSame(0.5, SmartUtility::calculate(3, true, 1, 5));
        $this->assertSame(0.0, SmartUtility::calculate(5, true, 1, 5));
    }
}
