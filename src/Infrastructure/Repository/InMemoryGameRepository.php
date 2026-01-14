<?php

declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\Model\Game;
use App\Domain\Repository\GameRepositoryInterface;

final class InMemoryGameRepository implements GameRepositoryInterface
{
  /** @var Game[] */
  private array $games = [];

  public function save(Game $game): void
  {
    $key = $this->getKey($game->homeTeam(), $game->awayTeam());
    $this->games[$key] = $game;
  }

  public function remove(Game $game): void
  {
    $key = $this->getKey($game->homeTeam(), $game->awayTeam());
    unset($this->games[$key]);
  }

  public function findByTeams(string $homeTeam, string $awayTeam): ?Game
  {
    $key = $this->getKey($homeTeam, $awayTeam);
    return $this->games[$key] ?? null;
  }

  public function findAll(): array
  {
    return array_values($this->games);
  }

  private function getKey(string $homeTeam, string $awayTeam): string
  {
    return strtolower(trim($homeTeam)) . '_' . strtolower(trim($awayTeam));
  }
}
