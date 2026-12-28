<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\Tests\data;

use Closure;
use Exception;

final readonly class Email
{
    private function __construct(
        public string $to,
        public bool $isUrgent,                                  // reported: a private constructor
    ) {
    }

    public static function of(string $to): self
    {
        return new self($to, true);
    }
}

final readonly class WithAMethod
{
    public function __construct(public bool $isUrgent)          // reported
    {
    }

    public function name(): string
    {
        return '';
    }
}

final class NotAllReadonly
{
    public readonly ?bool $isUrgent;                            // reported

    public int $count = 0;

    public function __construct()
    {
    }
}

final class NoConstructor
{
    public bool $isUrgent = false;                              // reported
}

final class Failed extends Exception
{
    public function __construct(public readonly bool $retryable)   // reported: it has an exception's methods
    {
    }
}

abstract class Properties
{
    protected static bool $loaded = false;                      // reported

    /** @var array<string, bool> */
    public array $seen = [];                                    // reported

    /** @var bool */
    protected $documented = false;                              // reported

    /** @var list<bool>|null */
    protected ?array $list = null;                              // reported

    /** @var Closure(bool): void */
    protected Closure $onToggle;                                // reported

    private bool $hidden = false;                               // reported
}

final class Redeclares extends Properties
{
    protected static bool $loaded = true;

    private bool $hidden = true;                                // reported: the parent's is private
}

trait HasFlag
{
    protected bool $flag = false;                               // reported
}

final class UsesFlag
{
    use HasFlag;

    private bool $own = false;                                  // reported
}

function anonymous(): object
{
    return new class () {
        public bool $flag = false;                              // reported
    };
}

abstract class Untyped
{
    /** @var mixed */
    protected $value;
}

final class DocumentsItAsABoolean extends Untyped
{
    /** @var bool */
    protected $value;                                           // reported: only this class makes it a boolean
}
