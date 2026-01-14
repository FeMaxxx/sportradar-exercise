<?php

declare(strict_types=1);

namespace App\Tests\Domain\ValueObject;

use App\Domain\ValueObject\Score;
use PHPUnit\Framework\TestCase;

final class ScoreTest extends TestCase
{
  public function testScoreIsCreated(): void
  {
    $score = new Score(2, 3);

    $this->assertSame(2, $score->home());
    $this->assertSame(3, $score->away());
    $this->assertSame(5, $score->total());
  }

  public function testNegativeScoreThrowsException(): void
  {
    $this->expectException(\InvalidArgumentException::class);

    new Score(-1, 0);
  }
}
