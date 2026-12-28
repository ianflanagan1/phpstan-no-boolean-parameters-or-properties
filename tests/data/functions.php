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
