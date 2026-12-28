<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties;

use Closure;
use PHPStan\Analyser\Scope;
use PHPStan\Type\NeverType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;

/**
 * Tells whether a declared type leaves someone to pass or hold a bare true or false
 */
final readonly class BooleanType
{
    private function __construct()
    {
    }

    /**
     * What makes the type boolean, to follow the name of what has it, or null where nothing does
     */
    public static function describe(Type $declared, Scope $scope): ?string
    {
        $type = TypeCombinator::removeNull($declared);

        return match (true) {
            // What is left of null alone, which PHPStan has iterate over itself
            $type instanceof NeverType => null,
            $type->isBoolean()->yes() => 'is a boolean',
            self::isCollection($type) => self::describe($type->getIterableValueType(), $scope) === null ? null : 'holds booleans',
            self::isFunction($type) => self::isPassedABoolean($type, $scope) ? 'is a function that is passed a boolean' : null,
            default => null,
        };
    }

    /**
     * Whether it is an array or one of PHP's own iterables. An array shape isn't one, since it names
     * what each of its values is, nor is a class of the project's, whose name does the same. Nor is one
     * that holds only true, such as `array<string, true>`: it is a set of its keys, and the true
     * says nothing that could be misread.
     */
    private static function isCollection(Type $type): bool
    {
        if (! $type->isIterable()->yes() || $type->isConstantArray()->yes() || $type->getIterableValueType()->isTrue()->yes()) {
            return false;
        }

        foreach ($type->getObjectClassReflections() as $class) {
            if (! $class->isBuiltin()) {
                return false;
            }
        }

        return true;
    }

    /**
     * Whether it is written as a function type, such as `Closure(int): string`. A class with an
     * __invoke() method isn't one: the method is where its parameters are declared.
     */
    private static function isFunction(Type $type): bool
    {
        return $type->isCallable()->yes() && array_diff($type->getObjectClassNames(), [Closure::class]) === [];
    }

    private static function isPassedABoolean(Type $type, Scope $scope): bool
    {
        foreach ($type->getCallableParametersAcceptors($scope) as $signature) {
            foreach ($signature->getParameters() as $parameter) {
                if (self::describe($parameter->getType(), $scope) !== null) {
                    return true;
                }
            }
        }

        return false;
    }
}
