<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Repository;

use App\Domain\Model\Game;
use App\Infrastructure\Repository\InMemoryGameRepository;
use PHPUnit\Framework\TestCase;

final class InMemoryGameRepositoryTest extends TestCase
{
  public function testSaveAndFind(): void
  {
    $repo = new InMemoryGameRepository();
    $game = new Game('Mexico', 'Canada');

    $repo->save($game);
    $found = $repo->findByTeams('Mexico', 'Canada');

    $this->assertSame($game, $found);
  }

  public function testRemove(): void
  {
    $repo = new InMemoryGameRepository();
    $game = new Game('Mexico', 'Canada');

    $repo->save($game);
    $repo->remove($game);

    $this->assertNull($repo->findByTeams('Mexico', 'Canada'));
  }

  public function testFindAll(): void
  {
    $repo = new InMemoryGameRepository();
    $game1 = new Game('A', 'B');
    $game2 = new Game('C', 'D');

    $repo->save($game1);
    $repo->save($game2);

    $all = $repo->findAll();
    $this->assertCount(2, $all);
    $this->assertContains($game1, $all);
    $this->assertContains($game2, $all);
  }
}
