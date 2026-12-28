<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Param;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;

/**
 * Reports each boolean parameter of a closure or arrow function, by its native type, since PHPStan
 * reads no PHPDoc of one. One passed to a parameter that takes a function is left alone: that
 * parameter decides what the closure is passed.
 *
 * @implements Rule<FunctionLike>
 */
final readonly class NoBooleanClosureParametersRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return FunctionLike::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        if ((! $node instanceof Closure && ! $node instanceof ArrowFunction) || self::isPassedToATakerOfFunctions($scope)) {
            return [];
        }

        $types = array_map(
            static fn (Param $param): Type => $scope->getFunctionType($param->type, $scope->isParameterValueNullable($param), $param->variadic),
            $node->params,
        );

        return BooleanParameter::errors($node->params, $types, $scope);
    }

    private static function isPassedToATakerOfFunctions(Scope $scope): bool
    {
        $calls = $scope->getFunctionCallStackWithParameters();
        $parameter = $calls === [] ? null : $calls[count($calls) - 1][1];

        return $parameter !== null && TypeCombinator::removeNull($parameter->getType())->isCallable()->yes();
    }
}
