<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use RockPaperLizardSpock\Moves\Lizard;
use RockPaperLizardSpock\Moves\Spock;

class MovesTest extends TestCase
{
    public function testLizardName(): void
    {
        $move = new Lizard();
        $this->assertEquals('Lizard', $move->name());
    }

    public function testSpockName(): void
    {
        $move = new Spock();
        $this->assertEquals('Spock', $move->name());
    }
}
