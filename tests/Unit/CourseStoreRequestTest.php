<?php

namespace Tests\Unit;

use Modules\Course\app\Http\Requests\CourseStoreRequest;
use PHPUnit\Framework\TestCase;

class CourseStoreRequestTest extends TestCase
{
    public function test_course_price_is_optional_but_still_validated_when_provided(): void
    {
        $priceRules = (new CourseStoreRequest())->rules()['price'];

        $this->assertContains('nullable', $priceRules);
        $this->assertContains('numeric', $priceRules);
        $this->assertNotContains('required', $priceRules);
    }
}
