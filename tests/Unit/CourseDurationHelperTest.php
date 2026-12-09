<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class CourseDurationHelperTest extends TestCase
{
    public function test_minutes_are_displayed_as_hours_and_minutes(): void
    {
        $this->assertSame('1 hrs 30 mins', minutesToHours(90));
    }

    public function test_stored_minutes_are_formatted_as_decimal_hours_for_forms(): void
    {
        $this->assertSame('1.5', minutesToDecimalHours(90));
        $this->assertSame('', minutesToDecimalHours(null));
    }
}
