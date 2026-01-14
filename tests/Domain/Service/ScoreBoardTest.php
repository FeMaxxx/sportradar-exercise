<?php

declare(strict_types=1);

namespace App\Tests\Domain\Service;

use App\Domain\Service\ScoreBoard;
use App\Infrastructure\Repository\InMemoryGameRepository;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;

final class ScoreBoardTest extends TestCase
{
  private ScoreBoard $scoreBoard;

  protected function setUp(): void
  {
    $repository = new InMemoryGameRepository();
    $this->scoreBoard = new ScoreBoard($repository);
  }

  public function testStartGameAndUpdateScore(): void
  {
    $this->scoreBoard->startGame('Mexico', 'Canada');
    $this->scoreBoard->updateScore('Mexico', 'Canada', 2, 3);

    $games = $this->scoreBoard->getSummary();
    $game = $games[0];

    $this->assertSame(2, $game->score()->home());
    $this->assertSame(3, $game->score()->away());
  }

  public function testFinishGame(): void
  {
    $this->scoreBoard->startGame('Brazil', 'Argentina');
    $this->scoreBoard->finishGame('Brazil', 'Argentina');

    $games = $this->scoreBoard->getSummary();
    $this->assertCount(0, $games);
  }

  public function testSummaryOrder(): void
  {
    $this->scoreBoard->startGame('Mexico', 'Canada');
    $this->scoreBoard->startGame('Spain', 'Brazil');
    $this->scoreBoard->updateScore('Mexico', 'Canada', 0, 5);
    $this->scoreBoard->updateScore('Spain', 'Brazil', 10, 2);

    $summary = $this->scoreBoard->getSummary();

    $this->assertSame('Spain', $summary[0]->homeTeam());
    $this->assertSame('Mexico', $summary[1]->homeTeam());
  }

  public function testCannotStartDuplicateGame(): void
  {
    $this->scoreBoard->startGame('Germany', 'France');
    $this->expectException(InvalidArgumentException::class);
    $this->scoreBoard->startGame('Germany', 'France');
  }

  public function testSummaryOrderTieBreakByMostRecent(): void
  {
    $this->scoreBoard->startGame('Uruguay', 'Italy');
    $this->scoreBoard->startGame('Argentina', 'Australia');

    $this->scoreBoard->updateScore('Uruguay', 'Italy', 3, 3);
    $this->scoreBoard->updateScore('Argentina', 'Australia', 2, 4);

    $summary = $this->scoreBoard->getSummary();

    $this->assertSame('Argentina', $summary[0]->homeTeam());
    $this->assertSame('Uruguay', $summary[1]->homeTeam());
  }

  public function testFinishNonExistingGameThrows(): void
  {
    $this->expectException(InvalidArgumentException::class);
    $this->scoreBoard->finishGame('Non', 'Existing');
  }

  public function testEmptyTeamNamesAreRejected(): void
  {
    $this->expectException(InvalidArgumentException::class);
    $this->scoreBoard->startGame('  ', 'Team');
  }

  public function testTrimmingMakesLookupsRobust(): void
  {
    $this->scoreBoard->startGame('  Mexico  ', '  Canada  ');

    $this->scoreBoard->updateScore('Mexico', 'Canada', 1, 1);

    $summary = $this->scoreBoard->getSummary();
    $this->assertSame('Mexico', $summary[0]->homeTeam());
    $this->assertSame('Canada', $summary[0]->awayTeam());
    $this->assertSame(2, $summary[0]->totalScore());
  }
}
