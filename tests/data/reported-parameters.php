<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\Tests\data;

use Closure;
use Generator;
use PHPUnit\Framework\Constraint\Constraint;

interface Mailer
{
    public function send(bool $urgent): void;                   // reported
}

abstract class Parameters
{
    public function __construct(bool $dryRun)                   // reported: the class isn't plain data
    {
    }

    abstract protected function nullable(?bool $flag): void;    // reported

    public static function either(null|bool $flag): void        // reported
    {
    }

    private function onlyTrue(true $flag): void                 // reported
    {
    }

    private function onlyFalse(?false $flag): void              // reported
    {
    }

    private function many(string $name, bool ...$flags): void   // reported
    {
    }

    private function byReference(bool &$found): void            // reported
    {
    }

    /**
     * @param list<bool> $list
     * @param array<string, bool>|null $map
     * @param iterable<bool> $iterable
     * @param Generator<int, bool> $generator
     * @param array<string, list<bool|null>> $nested
     * @param bool $documented
     * @param bool|null $maybe
     * @param non-empty-array<int, false> $set
     */
    private function byPhpDoc(
        array $list,                                            // reported
        ?array $map,                                            // reported
        iterable $iterable,                                     // reported
        Generator $generator,                                   // reported
        array $nested,                                          // reported
        $documented,                                            // reported
        mixed $maybe,                                           // reported
        array $set,                                             // reported
    ): void {
    }

    /**
     * @param Closure(int, bool): void $closure
     * @param (callable(bool): void)|null $callable
     * @param list<Closure(list<bool>): void> $closures
     */
    private function passedABoolean(
        Closure $closure,                                       // reported
        ?callable $callable,                                    // reported
        array $closures,                                        // reported
    ): void {
    }

    /**
     * @template T of bool
     * @param T $flag
     */
    private function boundToABoolean(bool $flag): void          // reported
    {
    }
}

final class Implementer implements Mailer
{
    public function send(bool $urgent, bool $alsoCopied = false): void   // reported: $alsoCopied only
    {
    }
}

enum Priority
{
    case High;

    public static function of(bool $urgent): self               // reported
    {
        return self::High;
    }
}

trait Sends
{
    private function sendWith(bool $urgent): void               // reported
    {
    }
}

final class UsesTrait
{
    use Sends;
}

abstract class ParentWithPrivateMethod
{
    private function hidden(bool $flag): void                   // reported
    {
    }
}

final class HidesMethod extends ParentWithPrivateMethod
{
    private function hidden(bool $flag): void                   // reported
    {
    }
}

final class ParentsConstructor extends Parameters
{
    public function __construct(bool $dryRun)                   // reported: PHP holds no class to its parent's constructor
    {
    }

    protected function nullable(?bool $flag): void
    {
    }
}

abstract class WidensAPackagesMethod extends Constraint
{
    protected function matches(mixed $other, bool $extra = false): bool   // reported: $extra
    {
        return true;
    }
}

interface TakesAnything
{
    /**
     * @param mixed $value
     */
    public function take($value): void;
}

final class DocumentsABoolean implements TakesAnything
{
    /**
     * @param bool $value
     */
    public function take($value): void                          // reported: only this class makes it a boolean
    {
    }
}

function anonymous(): object
{
    return new class () {
        public function run(bool $flag): void                   // reported
        {
        }
    };
}

abstract class WithPrivateSend
{
    private function send(bool|int $urgent): void
    {
    }
}

interface Unrelated
{
}

interface SendsSomehow
{
    public function send(): void;
}

final class DecidedByTheLastAbove extends WithPrivateSend implements Unrelated, SendsSomehow, Mailer
{
    public function send(bool $urgent = false): void
    {
    }
}
