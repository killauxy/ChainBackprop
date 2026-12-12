<?php
/**
 * Tests for ChainBackprop
 */

use PHPUnit\Framework\TestCase;
use Chainbackprop\Chainbackprop;

class ChainbackpropTest extends TestCase {
    private Chainbackprop $instance;

    protected function setUp(): void {
        $this->instance = new Chainbackprop(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Chainbackprop::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
