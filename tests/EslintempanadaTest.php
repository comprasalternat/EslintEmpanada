<?php
/**
 * Tests for EslintEmpanada
 */

use PHPUnit\Framework\TestCase;
use Eslintempanada\Eslintempanada;

class EslintempanadaTest extends TestCase {
    private Eslintempanada $instance;

    protected function setUp(): void {
        $this->instance = new Eslintempanada(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Eslintempanada::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
