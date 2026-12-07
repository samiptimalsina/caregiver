<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class GetTagsTest extends TestCase
{
    public function test_null_tags_return_an_empty_string(): void
    {
        $this->assertSame('', getTags(null));
    }
}
