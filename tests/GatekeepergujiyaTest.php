<?php
/**
 * Tests for GatekeeperGujiya
 */

use PHPUnit\Framework\TestCase;
use Gatekeepergujiya\Gatekeepergujiya;

class GatekeepergujiyaTest extends TestCase {
    private Gatekeepergujiya $instance;

    protected function setUp(): void {
        $this->instance = new Gatekeepergujiya(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Gatekeepergujiya::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
