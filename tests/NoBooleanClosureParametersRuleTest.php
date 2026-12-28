<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\Tests;

use IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\NoBooleanClosureParametersRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoBooleanClosureParametersRule>
 */
final class NoBooleanClosureParametersRuleTest extends RuleTestCase
{
    public function test_a_boolean_parameter_of_a_closure_is_reported_unless_it_is_passed_to_a_parameter_that_takes_a_function(): void
    {
        $this->analyse([__DIR__ . '/data/closures.php'], [
            self::parameter(13, 'flag', 'is a boolean'),
            self::parameter(15, 'flag', 'is a boolean'),
            self::parameter(16, 'flag', 'is a boolean'),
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
        return self::getContainer()->getByType(NoBooleanClosureParametersRule::class);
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
