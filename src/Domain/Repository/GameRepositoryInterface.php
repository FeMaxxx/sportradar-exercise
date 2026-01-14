<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Model\Game;

interface GameRepositoryInterface
{
  public function save(Game $game): void;

  public function remove(Game $game): void;

  public function findByTeams(string $homeTeam, string $awayTeam): ?Game;

  /**
   * @return Game[]
   */
  public function findAll(): array;
}
