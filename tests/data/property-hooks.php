<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\Tests\data;

interface Togglable
{
    public bool $isOn { get; }                                  // reported
}

final class Toggle implements Togglable
{
    public bool $isOn = false;
}

interface Named
{
    public string $name { get; }
}

abstract class WithPrivateState
{
    private int $isOn = 0;
}

final class DecidedByTheLastAbove extends WithPrivateState implements Named, Togglable
{
    public string $name = '';

    public bool $isOn = false;
}
