<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\Tests\data;

use ArrayAccess;
use Closure;
use IteratorAggregate;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\Attributes\TestWithJson;
use PHPUnit\Framework\Constraint\Constraint;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use SessionHandlerInterface;
use Traversable;

/**
 * @template T
 */
interface Box
{
    /**
     * @param T $value
     */
    public function put(mixed $value): void;
}

/**
 * @implements Box<bool>
 */
abstract class BooleanBox implements Box
{
    public function put(mixed $value): void
    {
    }
}

/**
 * @implements IteratorAggregate<int, bool>
 */
final class Answers implements IteratorAggregate
{
    public function getIterator(): Traversable
    {
        yield true;
    }
}

final class Allowed
{
    /**
     * @param Closure(int): bool $predicate
     * @param list<Closure(int): bool> $predicates
     * @param Box<bool> $box
     * @param list<string> $names
     * @param array{urgent: bool, copied: bool} $shape
     * @param Closure(string, list<int>): void $callback
     * @param array<string, mixed> $row
     * @param Closure $anyFunction
     * @param array<string, true> $set
     * @param array<string, non-empty-array<int, true>>|null $sets
     * @param iterable<true> $iterableOfTrue
     * @param Closure(array<string, true>): void $passedASet
     */
    public function parameters(
        Closure $predicate,
        array $predicates,
        Box $box,
        Answers $answers,
        array $names,
        array $shape,
        Closure $callback,
        array $row,
        Closure $anyFunction,
        bool|int $number,
        bool|string|int|float|null $anyScalar,
        mixed $anything,
        null $nothing,
        $untyped,
        iterable $items,
        Toggles $invokable,
        array $set,
        ?array $sets,
        iterable $iterableOfTrue,
        Closure $passedASet,
    ): bool {
        return true;
    }
}

final class Toggles
{
    #[DataProvider('flags')]
    public function __invoke(bool $flag): void
    {
    }
}

interface Port
{
    public function setUrgent(bool|int $urgent): void;
}

final readonly class Request
{
    public function __construct(bool $urgent, public string $to)
    {
    }
}

final class Session implements SessionHandlerInterface
{
    public function close(): bool
    {
        return true;
    }

    public function destroy(string $id): bool
    {
        return true;
    }

    public function gc(int $max_lifetime): int|false
    {
        return 0;
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        return '';
    }

    public function write(string $id, string $data): bool
    {
        return true;
    }
}

final class PackagesSignature extends Constraint
{
    public function evaluate(mixed $other, string $description = '', bool $returnResult = false): ?bool
    {
        return null;
    }

    /**
     * @param bool $other
     */
    protected function matches(mixed $other): bool
    {
        return true;
    }

    public function toString(): string
    {
        return '';
    }
}

/**
 * @implements ArrayAccess<int, mixed>
 */
abstract class PhpsInterface implements ArrayAccess
{
    /**
     * @param bool $value
     */
    public function offsetSet(mixed $offset, mixed $value): void
    {
    }
}

abstract class PhpsSignature extends ReflectionMethod
{
    public function setAccessible(bool $accessible): void
    {
    }
}

interface BuiltWithAFlag
{
    public function __construct(string $name, int|bool $flag);
}

final class CasesTest extends TestCase
{
    #[DataProvider('days')]
    public function test_provided(int $day, bool $expected): void
    {
    }

    #[DataProviderExternal(Allowed::class, 'days')]
    public function test_provided_from_elsewhere(int $day, bool $expected): void
    {
    }

    #[Test, TestWith([1, true])]
    public function written_out(int $day, bool $expected): void
    {
    }

    #[Test]
    #[TestWithJson('[1, true]')]
    public function written_as_json(int $day, bool $expected): void
    {
    }
}
