<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties;

use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ArrayDimFetch;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\AssignOp;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Stmt\ClassLike;
use PhpParser\NodeFinder;
use PHPStan\Node\ClassPropertyNode;
use PHPStan\Type\Type;

/**
 * Tells a private array that keeps what a predicate gave for each key: the class stores into it by
 * key, only what it computed and never a literal true or false, and gives it no other array than an
 * empty one. It holds the predicate's results, which may be boolean, and no state of its own.
 */
final readonly class PredicateCache
{
    private function __construct()
    {
    }

    public static function is(ClassPropertyNode $property, Type $type, ClassLike $class): bool
    {
        if (! $property->isPrivate() || $property->isPromoted() || ! $type->isArray()->yes() || ! $type->getIterableValueType()->isBoolean()->yes()) {
            return false;
        }

        $default = $property->getDefault();

        if ($default !== null && ! self::isEmptyArray($default)) {
            return false;
        }

        $finder = new NodeFinder();
        $assigns = [
            ...$finder->findInstanceOf($class->stmts, Assign::class),
            ...$finder->findInstanceOf($class->stmts, AssignOp::class),
        ];
        $stores = 0;

        foreach ($assigns as $assign) {
            if (self::isProperty($assign->var, $property->getName())) {
                if (! self::isEmptyArray($assign->expr)) {
                    return false;
                }
            } elseif ($assign->var instanceof ArrayDimFetch && self::isProperty($assign->var->var, $property->getName())) {
                if ($assign->var->dim === null || $assign->expr instanceof ConstFetch) {
                    return false;
                }

                $stores++;
            }
        }

        return $stores > 0;
    }

    private static function isProperty(Expr $expr, string $name): bool
    {
        return $expr instanceof PropertyFetch
            && $expr->var instanceof Variable
            && $expr->var->name === 'this'
            && $expr->name instanceof Identifier
            && $expr->name->name === $name;
    }

    private static function isEmptyArray(Expr $expr): bool
    {
        return $expr instanceof Array_ && $expr->items === [];
    }
}
