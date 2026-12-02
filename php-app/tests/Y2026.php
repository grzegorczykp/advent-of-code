<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

final class Y2026 extends TestCase
{
    public function testDay1(): void
    {
        $assignment = new \App2026\Assignments\Day1(true);
        $result = $assignment->run();
        $this->assertIsArray($result);
        $this->assertArrayHasKey(0, $result);
        $this->assertEquals(186276, $result[0]);
        $this->assertArrayHasKey(1, $result);
        $this->assertEquals(193050, $result[1]);
    }

    public function testDay2(): void
    {
        $assignment = new \App2026\Assignments\Day2(true);
        $result = $assignment->run();
        $this->assertIsArray($result);
        $this->assertArrayHasKey(0, $result);
        $this->assertEquals(16, $result[0]);
        $this->assertArrayHasKey(1, $result);
        $this->assertEquals(32, $result[1]);
    }
}
