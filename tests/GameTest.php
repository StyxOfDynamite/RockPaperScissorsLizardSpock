<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use RockPaperLizardSpock\Game;
use RockPaperLizardSpock\Moves\Lizard;
use RockPaperLizardSpock\Moves\Spock;
use StyxOfDynamite\RockPaperScissors\Moves\Paper;
use StyxOfDynamite\RockPaperScissors\Moves\Rock;
use StyxOfDynamite\RockPaperScissors\Moves\Scissors;

class GameTest extends TestCase
{
    private Game $game;

    protected function setUp(): void
    {
        $this->game = new Game();
    }

    public function testTie(): void
    {
        $this->assertEquals("It's a tie!", $this->game->play(new Rock(), new Rock()));
        $this->assertEquals("It's a tie!", $this->game->play(new Lizard(), new Lizard()));
    }

    public function testRockBeatsLizard(): void
    {
        $this->assertEquals("Rock beats Lizard", $this->game->play(new Rock(), new Lizard()));
        $this->assertEquals("Rock beats Lizard", $this->game->play(new Lizard(), new Rock()));
    }

    public function testLizardBeatsSpock(): void
    {
        $this->assertEquals("Lizard beats Spock", $this->game->play(new Lizard(), new Spock()));
        $this->assertEquals("Lizard beats Spock", $this->game->play(new Spock(), new Lizard()));
    }

    public function testSpockBeatsScissors(): void
    {
        $this->assertEquals("Spock beats Scissors", $this->game->play(new Spock(), new Scissors()));
        $this->assertEquals("Spock beats Scissors", $this->game->play(new Scissors(), new Spock()));
    }

    public function testScissorsBeatsLizard(): void
    {
        $this->assertEquals("Scissors beats Lizard", $this->game->play(new Scissors(), new Lizard()));
        $this->assertEquals("Scissors beats Lizard", $this->game->play(new Lizard(), new Scissors()));
    }

    public function testLizardBeatsPaper(): void
    {
        $this->assertEquals("Lizard beats Paper", $this->game->play(new Lizard(), new Paper()));
        $this->assertEquals("Lizard beats Paper", $this->game->play(new Paper(), new Lizard()));
    }

    public function testPaperBeatsSpock(): void
    {
        $this->assertEquals("Paper beats Spock", $this->game->play(new Paper(), new Spock()));
        $this->assertEquals("Paper beats Spock", $this->game->play(new Spock(), new Paper()));
    }

    public function testSpockBeatsRock(): void
    {
        $this->assertEquals("Spock beats Rock", $this->game->play(new Spock(), new Rock()));
        $this->assertEquals("Spock beats Rock", $this->game->play(new Rock(), new Spock()));
    }

    public function testGetComputersMove(): void
    {
        $move = $this->game->getComputersMove();
        $this->assertInstanceOf(\StyxOfDynamite\RockPaperScissors\Move::class, $move);
        $this->assertContains($move->name(), ['Rock', 'Paper', 'Scissors', 'Lizard', 'Spock']);
    }
}
