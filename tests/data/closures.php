<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\Tests\data;

use Closure;

final class RowReader
{
    public function make(mixed $anything): void
    {
        $closure = function (bool $flag): void {                // reported
        };
        $arrow = static fn (int $number, ?bool $flag): int => $number;   // reported
        var_dump(fn (bool $flag): int => 1);                    // reported: var_dump() takes anything
        $predicate = static fn (int $day): bool => $day > 5;
        $untyped = static fn ($flag): int => 1;
    }

    /**
     * @param list<int> $numbers
     */
    public function pass(array $numbers): void
    {
        array_filter($numbers, fn (bool $flag): bool => $flag);
        array_map(function (bool $flag): int {
            return 1;
        }, [true]);
        $this->each(static fn (bool $flag): int => 1);
        $this->eachOrNone(static fn (bool $flag): int => 1);
    }

    private function each(Closure $function): void
    {
    }

    private function eachOrNone(?Closure $function): void
    {
    }
}
