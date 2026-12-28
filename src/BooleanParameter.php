<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties;

use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Param;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\Type;

/**
 * What the rules for parameters report. A promoted parameter isn't among it: it is a property, and
 * reported as that.
 */
final readonly class BooleanParameter
{
    private function __construct()
    {
    }

    /**
     * The errors for the parameters whose type is boolean
     *
     * @param array<Param> $params
     * @param array<Type> $types the types of the parameters to look at, each at the position of its parameter in $params
     * @return list<IdentifierRuleError>
     */
    public static function errors(array $params, array $types, Scope $scope): array
    {
        $errors = [];

        foreach ($types as $position => $type) {
            $param = $params[$position];
            $boolean = BooleanType::describe($type, $scope);

            if ($boolean === null || $param->isPromoted()) {
                continue;
            }

            $errors[] = RuleErrorBuilder::message(sprintf(
                'The parameter `$%s` %s, and `true` or `false` doesn\'t say what it chooses.',
                $param->var instanceof Variable && is_string($param->var->name) ? $param->var->name : '',
                $boolean,
            ))
                ->identifier('noBooleanParametersOrProperties.parameter')
                ->line($param->getStartLine())
                ->tip('Use an enum whose cases name the choices, or a sealed union where a choice carries data, or write a function for each choice.')
                ->build();
        }

        return $errors;
    }
}
