<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\Tests;

use IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\NoBooleanFunctionParametersRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoBooleanFunctionParametersRule>
 */
final class NoBooleanFunctionParametersRuleTest extends RuleTestCase
{
    public function test_a_boolean_parameter_of_a_function_is_reported_and_a_boolean_result_is_not(): void
    {
        $this->analyse([__DIR__ . '/data/functions.php'], [
            self::parameter(7, 'urgent', 'is a boolean'),
            self::parameter(14, 'answers', 'holds booleans'),
            self::parameter(26, 'trueOrNull', 'holds booleans'),
            self::parameter(30, 'flag', 'is a boolean'),
        ]);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoBooleanFunctionParametersRule::class);
    }

    /**
     * @return array{string, int, string}
     */
    private static function parameter(int $line, string $name, string $boolean): array
    {
        return [
            "The parameter `\${$name}` {$boolean}, and `true` or `false` doesn't say what it chooses.",
            $line,
            'Use an enum whose cases name the choices, or a sealed union where a choice carries data, or write a function for each choice.',
        ];
    }
}
