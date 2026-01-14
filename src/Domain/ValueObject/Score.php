<?php

declare(strict_types=1);

namespace App\Domain\ValueObject;

use InvalidArgumentException;

final class Score
{
  private int $home;
  private int $away;

  public function __construct(int $home, int $away)
  {
    if ($home < 0 || $away < 0) {
      throw new InvalidArgumentException('Score cannot be negative.');
    }

    $this->home = $home;
    $this->away = $away;
  }

  public function home(): int
  {
    return $this->home;
  }

  public function away(): int
  {
    return $this->away;
  }

  public function total(): int
  {
    return $this->home + $this->away;
  }
}
