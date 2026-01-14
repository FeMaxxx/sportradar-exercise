<?php

declare(strict_types=1);

namespace App\Domain\Model;

use App\Domain\ValueObject\Score;
use InvalidArgumentException;

final class Game
{
  private string $homeTeam;
  private string $awayTeam;
  private Score $score;
  private float $createdAt;

  public function __construct(string $homeTeam, string $awayTeam)
  {
    if ($homeTeam === $awayTeam) {
      throw new InvalidArgumentException('Home and away teams must be different.');
    }

    $this->homeTeam = $homeTeam;
    $this->awayTeam = $awayTeam;
    $this->score = new Score(0, 0);
    $this->createdAt = microtime(true);
  }

  public function homeTeam(): string
  {
    return $this->homeTeam;
  }

  public function awayTeam(): string
  {
    return $this->awayTeam;
  }

  public function score(): Score
  {
    return $this->score;
  }

  public function createdAt(): float
  {
    return $this->createdAt;
  }

  public function updateScore(int $home, int $away): void
  {
    $this->score = new Score($home, $away);
  }

  public function totalScore(): int
  {
    return $this->score->total();
  }
}
