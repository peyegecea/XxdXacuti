<?php
/**
 * Tests for XxdXacuti
 */

use PHPUnit\Framework\TestCase;
use Xxdxacuti\Xxdxacuti;

class XxdxacutiTest extends TestCase {
    private Xxdxacuti $instance;

    protected function setUp(): void {
        $this->instance = new Xxdxacuti(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Xxdxacuti::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
