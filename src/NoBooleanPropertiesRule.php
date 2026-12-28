<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties;

use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\ClassPropertiesNode;
use PHPStan\Node\ClassPropertyNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports each boolean property, which can't gain a third state, and which a second boolean beside
 * it gives combinations that mean nothing. One of a plain-data class is left alone, as is one whose
 * type the property it redeclares decides, and a cache of a predicate's results.
 *
 * @implements Rule<ClassPropertiesNode>
 */
final readonly class NoBooleanPropertiesRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return ClassPropertiesNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $class = $node->getClassReflection();

        if (PlainData::is($class)) {
            return [];
        }

        $errors = [];

        foreach ($node->getProperties() as $property) {
            $type = $class->getNativeProperty($property->getName())->getReadableType();
            $boolean = BooleanType::describe($type, $scope);

            if ($boolean === null || self::isDecidedAbove($class, $property, $scope) || PredicateCache::is($property, $type, $node->getClass())) {
                continue;
            }

            $errors[] = RuleErrorBuilder::message(sprintf(
                'The property `$%s` %s, and `true` or `false` doesn\'t say what state it stands for.',
                $property->getName(),
                $boolean,
            ))
                ->identifier('noBooleanParametersOrProperties.property')
                ->file(self::fileOf($property, $class, $scope))
                ->line($property->getStartLine())
                ->tip('Hold an enum whose cases name the states, or a sealed union where a state carries data.')
                ->build();
        }

        return $errors;
    }

    /**
     * Whether a class or interface above this one has the property, and either is outside the
     * project or declares it a boolean, which is reported there
     */
    private static function isDecidedAbove(ClassReflection $class, ClassPropertyNode $property, Scope $scope): bool
    {
        foreach ([...$class->getParents(), ...$class->getInterfaces()] as $ancestor) {
            if (! $ancestor->hasNativeProperty($property->getName())) {
                continue;
            }

            $inherited = $ancestor->getNativeProperty($property->getName());

            if ($inherited->isPrivate()) {
                continue;
            }

            if (OutsideCode::declares($inherited->getDeclaringClass()) || BooleanType::describe($inherited->getReadableType(), $scope) !== null) {
                return true;
            }
        }

        return false;
    }

    /**
     * The file that declares the property: a trait's, where the class gets it from one. A trait has
     * the properties of the traits it uses too, which come after it.
     */
    private static function fileOf(ClassPropertyNode $property, ClassReflection $class, Scope $scope): string
    {
        $file = $scope->getFile();

        foreach ($property->isDeclaredInTrait() ? $class->getTraits(true) : [] as $trait) {
            if ($trait->hasNativeProperty($property->getName())) {
                $file = $trait->getFileName() ?? $file;
            }
        }

        return $file;
    }
}
