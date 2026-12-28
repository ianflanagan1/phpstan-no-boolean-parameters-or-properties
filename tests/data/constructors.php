<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\Tests\data;

interface MadeWithAFlag
{
    public function __construct(bool $flag);                    // reported
}

abstract class AbstractlyMadeWithAFlag
{
    abstract public function __construct(bool $flag);           // reported
}

final class MadeAsTheInterfaceSays implements MadeWithAFlag
{
    public function __construct(bool $flag)
    {
    }
}

final class MadeAsTheClassSays extends AbstractlyMadeWithAFlag
{
    public function __construct(bool $flag)
    {
    }
}

final class Promoted
{
    private function __construct(public readonly bool $flag, bool $other)   // reported: $other; $flag is a property
    {
    }
}
