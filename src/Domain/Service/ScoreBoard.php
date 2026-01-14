<?php

declare(strict_types=1);

namespace App\Domain\Service;

use App\Domain\Model\Game;
use App\Domain\Repository\GameRepositoryInterface;
use InvalidArgumentException;

final class ScoreBoard
{
  private GameRepositoryInterface $repository;

  public function __construct(GameRepositoryInterface $repository)
  {
    $this->repository = $repository;
  }

  public function startGame(string $homeTeam, string $awayTeam): void
  {
    $homeTeam = trim($homeTeam);
    $awayTeam = trim($awayTeam);

    if ($homeTeam === '' || $awayTeam === '') {
      throw new InvalidArgumentException('Team names must be non-empty.');
    }

    if ($this->repository->findByTeams($homeTeam, $awayTeam)) {
      throw new InvalidArgumentException('Game already exists.');
    }

    $game = new Game($homeTeam, $awayTeam);
    $this->repository->save($game);
  }

  public function finishGame(string $homeTeam, string $awayTeam): void
  {
    $homeTeam = trim($homeTeam);
    $awayTeam = trim($awayTeam);

    $game = $this->repository->findByTeams($homeTeam, $awayTeam);
    if (!$game) {
      throw new InvalidArgumentException('Game not found.');
    }

    $this->repository->remove($game);
  }

  public function updateScore(string $homeTeam, string $awayTeam, int $homeScore, int $awayScore): void
  {
    $homeTeam = trim($homeTeam);
    $awayTeam = trim($awayTeam);

    $game = $this->repository->findByTeams($homeTeam, $awayTeam);
    if (!$game) {
      throw new InvalidArgumentException('Game not found.');
    }

    $game->updateScore($homeScore, $awayScore);
    $this->repository->save($game);
  }

  /**
   * @return Game[]
   */
  public function getSummary(): array
  {
    $games = $this->repository->findAll();

    usort($games, function (Game $a, Game $b) {
      $scoreDiff = $b->totalScore() <=> $a->totalScore();
      return $scoreDiff !== 0
        ? $scoreDiff
        : $b->createdAt() <=> $a->createdAt();
    });

    return $games;
  }
}
