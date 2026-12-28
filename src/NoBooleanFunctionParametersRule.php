<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties;

use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InFunctionNode;
use PHPStan\Reflection\ParameterReflection;
use PHPStan\Rules\Rule;
use PHPStan\Type\Type;

/**
 * Reports each boolean parameter of a function, whose argument says nothing where it is passed
 *
 * @implements Rule<InFunctionNode>
 */
final readonly class NoBooleanFunctionParametersRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return InFunctionNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $types = array_map(
            static fn (ParameterReflection $parameter): Type => $parameter->getType(),
            $node->getFunctionReflection()->getParameters(),
        );

        return BooleanParameter::errors($node->getOriginalNode()->params, $types, $scope);
    }
}
