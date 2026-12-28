<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties;

use Override;
use PhpParser\Node;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassMethodNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\ExtendedMethodReflection;
use PHPStan\Rules\Rule;

/**
 * Reports each boolean parameter of a method, whose argument says nothing where it is passed. One
 * whose type something else decides is left alone: the signature the method overrides, or the rows
 * a PHPUnit test is run on. So is one of a plain-data class's constructor.
 *
 * @implements Rule<InClassMethodNode>
 */
final readonly class NoBooleanMethodParametersRule implements Rule
{
    /**
     * The attributes that make a test method's parameters the columns of a table of cases
     */
    private const array TABLES = [
        'PHPUnit\Framework\Attributes\DataProvider',
        'PHPUnit\Framework\Attributes\DataProviderExternal',
        'PHPUnit\Framework\Attributes\TestWith',
        'PHPUnit\Framework\Attributes\TestWithJson',
    ];

    #[Override]
    public function getNodeType(): string
    {
        return InClassMethodNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $declaration = $node->getOriginalNode();
        $class = $node->getClassReflection();
        $name = $declaration->name->toLowerString();

        if (self::isRunOnATable($declaration) || ($name === '__construct' && PlainData::is($class))) {
            return [];
        }

        $types = [];

        foreach ($node->getMethodReflection()->getParameters() as $position => $parameter) {
            if (! self::isDecidedAbove($class, $name, $position, $scope)) {
                $types[$position] = $parameter->getType();
            }
        }

        return BooleanParameter::errors($declaration->params, $types, $scope);
    }

    private static function isRunOnATable(ClassMethod $method): bool
    {
        foreach ($method->attrGroups as $group) {
            foreach ($group->attrs as $attribute) {
                if (in_array($attribute->name->toString(), self::TABLES, true)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Whether a method above this one has a parameter in the same place that decides this one's type:
     * one declared outside the project, or a boolean one, which is reported there
     */
    private static function isDecidedAbove(ClassReflection $class, string $method, int $position, Scope $scope): bool
    {
        foreach ([...$class->getParents(), ...$class->getInterfaces()] as $ancestor) {
            if (! $ancestor->hasNativeMethod($method)) {
                continue;
            }

            $inherited = $ancestor->getNativeMethod($method);

            // PHP holds a constructor only to an abstract one or an interface's, and no method to
            // a private one.
            if ($inherited->isPrivate() || ($method === '__construct' && ! self::isAbstract($inherited))) {
                continue;
            }

            $parameter = $inherited->getVariants()[0]->getParameters()[$position] ?? null;

            if ($parameter === null) {
                continue;
            }

            if (OutsideCode::declares($inherited->getDeclaringClass()) || BooleanType::describe($parameter->getType(), $scope) !== null) {
                return true;
            }
        }

        return false;
    }

    private static function isAbstract(ExtendedMethodReflection $method): bool
    {
        $abstract = $method->isAbstract();

        return $method->getDeclaringClass()->isInterface() || (is_bool($abstract) ? $abstract : $abstract->yes());
    }
}
