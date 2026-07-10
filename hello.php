<?php
/**
 * Simple PHP demo script.
 */
declare(strict_types=1);

function greet(string $name = 'world'): string
{
    $time = new DateTimeImmutable('now');
    $hour = (int) $time->format('G');

    if ($hour < 12) {
        $period = 'morning';
    } elseif ($hour < 18) {
        $period = 'afternoon';
    } else {
        $period = 'evening';
    }

    return sprintf('Good %s, %s! Today is %s.', $period, $name, $time->format('l'));
}

$name = $argv[1] ?? 'world';
echo greet($name) . PHP_EOL;
