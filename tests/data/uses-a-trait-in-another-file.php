<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\Tests\data;

trait InTheSameFile
{
    private int $count = 0;
}

final class Switch_
{
    use InTheSameFile;
    use Nested;
}
