<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\Tests\data;

function sendEmail(string $to, bool $urgent): void              // reported
{
}

/**
 * @param list<bool> $answers
 */
function record(array $answers): void                           // reported
{
}

function isWeekend(int $day): bool
{
    return $day > 5;
}

/**
 * @param array<string, true|null> $trueOrNull
 */
function trueOrNull(array $trueOrNull): void                   // reported: null is a second state
{
}

function bareTrue(?true $flag): void                           // reported
{
}
