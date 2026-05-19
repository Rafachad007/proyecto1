<?php

namespace Tests\Unit;

use App\Http\Controllers\OperationControllers;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }

    public function test_addition(): void
    {
        $controller = new OperationControllers;
        $result = $controller->addition(2, 3);

        $this->assertEquals(5, $result);
        $this->assertNotNull($result);
        $this->assertIsInt($result);
    }
}
