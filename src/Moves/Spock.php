<?php

declare(strict_types=1);

namespace RockPaperLizardSpock\Moves;

use StyxOfDynamite\RockPaperScissors\Move;

class Spock extends Move
{
    public function name(): string
    {
        return 'Spock';
    }
}
