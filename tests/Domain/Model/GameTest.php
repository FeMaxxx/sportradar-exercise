<?php

declare(strict_types=1);

namespace App\Tests\Domain\Model;

use App\Domain\Model\Game;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;

final class GameTest extends TestCase
{
  public function testGameCreation(): void
  {
    $game = new Game('Mexico', 'Canada');

    $this->assertSame('Mexico', $game->homeTeam());
    $this->assertSame('Canada', $game->awayTeam());
    $this->assertSame(0, $game->score()->total());
    $this->assertIsFloat($game->createdAt());
  }

  public function testUpdateScore(): void
  {
    $game = new Game('Mexico', 'Canada');
    $game->updateScore(2, 3);

    $this->assertSame(2, $game->score()->home());
    $this->assertSame(3, $game->score()->away());
    $this->assertSame(5, $game->totalScore());
  }

  public function testSameTeamsThrowsException(): void
  {
    $this->expectException(InvalidArgumentException::class);
    new Game('Brazil', 'Brazil');
  }
}
