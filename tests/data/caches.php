<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\Tests\data;

final class Words
{
    /** @var array<string, bool> */
    private array $long = [];

    /** @var array<string, bool> */
    private array $short;

    /** @var array<string, bool> */
    private array $filledIfMissing = [];

    /** @var array<string, bool> */
    private array $alsoFilledIfMissing = [];

    /** @var array<string, bool> */
    private array $stored = [];                                 // reported: a set, of literals

    /** @var array<string, bool> */
    private array $storedBoth = [];                             // reported: a literal once

    /** @var array<string, bool> */
    private array $given = [];                                  // reported: given an array

    /** @var array<string, bool> */
    private array $started = ['a' => true];                     // reported: starts with an entry

    /** @var array<string, bool> */
    private array $neverStored = [];                            // reported

    /** @var array<string, bool> */
    protected array $shared = [];                               // reported: a subclass can store in it

    /** @var list<bool> */
    private array $appended = [];                               // reported: has no keys of its own

    /** @var array<string, bool|null> */
    private array $orNull = [];                                 // reported: null is a third state

    private bool $last = false;                                 // reported

    /**
     * @param array<string, bool> $given
     * @param array<string, bool> $promoted
     */
    public function __construct(
        array $given,
        private array $promoted,                                // reported
    ) {
        $this->short = [];
        $this->given = $given;
    }

    public function read(string $word, self $other): void
    {
        $long = strlen($word) > 5;
        $this->long[$word] = $long;
        $this->short[$word] = ! $long;
        $this->filledIfMissing[$word] ??= strlen($word) > 9;
        $this->alsoFilledIfMissing[$word] ??= strlen($word) > 9;
        $this->stored[$word] = true;
        $this->storedBoth[$word] = $long;
        $this->storedBoth[$word] = false;
        $this->given[$word] = $long;
        $this->started[$word] = $long;
        $other->neverStored[$word] = $long;
        $neverStored[$word] = $long;
        $this->shared[$word] = $long;
        $this->appended[] = $long;
        $this->orNull[$word] = $long;
        $this->promoted[$word] = $long;
        $this->last = $long;
        $this->neverStored()[$word] = $long;
        $this->{$word}[$word] = $long;
    }
}
