<?php

declare(strict_types=1);

namespace RockPaperLizardSpock;

use StyxOfDynamite\RockPaperScissors\Move;
use StyxOfDynamite\RockPaperScissors\Moves\Paper;
use StyxOfDynamite\RockPaperScissors\Moves\Rock;
use StyxOfDynamite\RockPaperScissors\Moves\Scissors;
use StyxOfDynamite\RockPaperScissors\Rules\RuleSet;
use RockPaperLizardSpock\Moves\Lizard;
use RockPaperLizardSpock\Moves\Spock;

use StyxOfDynamite\RockPaperScissors\Rules\MatchupResolver;

class Game
{
    private MatchupResolver $resolver;

    private const MOVES = [
        Rock::class,
        Paper::class,
        Scissors::class,
        Lizard::class,
        Spock::class,
    ];

    public function __construct()
    {
        $rules = RuleSet::fromBeatsMap([
            Scissors::class => [Paper::class, Lizard::class],
            Paper::class    => [Rock::class, Spock::class],
            Rock::class     => [Lizard::class, Scissors::class],
            Lizard::class   => [Spock::class, Paper::class],
            Spock::class    => [Scissors::class, Rock::class],
        ]);

        $this->resolver = new MatchupResolver($rules);
    }

    public function play(Move $move1, Move $move2): string
    {
        $result = $this->resolver->resolve($move1, $move2);

        if ($result === 0) {
            return "It's a tie!";
        }

        if ($result === 1) {
            return "{$move1->name()} beats {$move2->name()}";
        }

        return "{$move2->name()} beats {$move1->name()}";
    }

    public function getComputersMove(): Move
    {
        $moveClass = self::MOVES[array_rand(self::MOVES)];
        return new $moveClass();
    }
}
