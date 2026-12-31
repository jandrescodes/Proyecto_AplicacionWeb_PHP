<?php

declare(strict_types=1);

namespace Tests\Unit\Presentation;

use App\Presentation\Http\Request;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class RequestTest extends TestCase
{
    protected function tearDown(): void
    {
        $_GET = [];
    }

    #[Test]
    public function getStringIgnoresArrayValues(): void
    {
        $_GET = ['error' => ['x']];

        $this->assertNull((new Request())->getString('error'));
    }

    #[Test]
    public function getStringReturnsTheString(): void
    {
        $_GET = ['error' => 'Aviso'];

        $this->assertSame('Aviso', (new Request())->getString('error'));
    }
}
