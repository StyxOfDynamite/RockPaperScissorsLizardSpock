<?php

declare(strict_types=1);

namespace RockPaperLizardSpock\Moves;

use StyxOfDynamite\RockPaperScissors\Move;

class Lizard extends Move
{
    public function name(): string
    {
        return 'Lizard';
    }
}
