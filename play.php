<?php

require_once __DIR__ . '/vendor/autoload.php';

use RockPaperLizardSpock\Game;
use StyxOfDynamite\RockPaperScissors\Move;

if ($argc < 2) {
    echo "Usage: php play.php <Move1> [Move2]\n";
    exit(1);
}

$move1Name = ucfirst(strtolower($argv[1]));
$move2Name = isset($argv[2]) ? ucfirst(strtolower($argv[2])) : null;

$game = new Game();

try {
    $move1 = createMove($move1Name);
    $move2 = $move2Name ? createMove($move2Name) : $game->getComputersMove();

    if (!$move2Name) {
        echo "Computer chose: " . $move2->name() . PHP_EOL;
    }

    echo $game->play($move1, $move2) . PHP_EOL;
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
    exit(1);
}

function createMove(string $name): Move
{
    $class = match ($name) {
        'Rock' => \StyxOfDynamite\RockPaperScissors\Moves\Rock::class,
        'Paper' => \StyxOfDynamite\RockPaperScissors\Moves\Paper::class,
        'Scissors' => \StyxOfDynamite\RockPaperScissors\Moves\Scissors::class,
        'Lizard' => \RockPaperLizardSpock\Moves\Lizard::class,
        'Spock' => \RockPaperLizardSpock\Moves\Spock::class,
        default => throw new \Exception("Invalid move: $name"),
    };

    return new $class();
}
