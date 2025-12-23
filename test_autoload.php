<?php

require_once __DIR__ . '/vendor/autoload.php';

use RockPaperLizardSpock\Example;

try {
    $example = new Example();
    echo $example->sayHello() . PHP_EOL;
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
    exit(1);
}
