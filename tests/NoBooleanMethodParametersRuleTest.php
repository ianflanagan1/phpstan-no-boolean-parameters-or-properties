<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\Tests;

use IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\NoBooleanMethodParametersRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoBooleanMethodParametersRule>
 */
final class NoBooleanMethodParametersRuleTest extends RuleTestCase
{
    public function test_a_boolean_parameter_is_reported_whatever_declares_it_and_however_its_type_is_written(): void
    {
        $this->analyse([__DIR__ . '/data/reported-parameters.php'], [
            self::parameter(13, 'urgent', 'is a boolean'),
            self::parameter(18, 'dryRun', 'is a boolean'),
            self::parameter(22, 'flag', 'is a boolean'),
            self::parameter(24, 'flag', 'is a boolean'),
            self::parameter(28, 'flag', 'is a boolean'),
            self::parameter(32, 'flag', 'is a boolean'),
            self::parameter(36, 'flags', 'is a boolean'),
            self::parameter(40, 'found', 'is a boolean'),
            self::parameter(55, 'list', 'holds booleans'),
            self::parameter(56, 'map', 'holds booleans'),
            self::parameter(57, 'iterable', 'holds booleans'),
            self::parameter(58, 'generator', 'holds booleans'),
            self::parameter(59, 'nested', 'holds booleans'),
            self::parameter(60, 'documented', 'is a boolean'),
            self::parameter(61, 'maybe', 'is a boolean'),
            self::parameter(62, 'set', 'holds booleans'),
            self::parameter(72, 'closure', 'is a function that is passed a boolean'),
            self::parameter(73, 'callable', 'is a function that is passed a boolean'),
            self::parameter(74, 'closures', 'holds booleans'),
            self::parameter(82, 'flag', 'is a boolean'),
            self::parameter(89, 'alsoCopied', 'is a boolean'),
            self::parameter(98, 'urgent', 'is a boolean'),
            self::parameter(106, 'urgent', 'is a boolean'),
            self::parameter(118, 'flag', 'is a boolean'),
            self::parameter(125, 'flag', 'is a boolean'),
            self::parameter(132, 'dryRun', 'is a boolean'),
            self::parameter(143, 'extra', 'is a boolean'),
            self::parameter(162, 'value', 'is a boolean'),
            self::parameter(170, 'flag', 'is a boolean'),
        ]);
    }

    public function test_a_constructors_parameter_is_reported_unless_php_holds_it_to_the_one_above(): void
    {
        $this->analyse([__DIR__ . '/data/constructors.php'], [
            self::parameter(9, 'flag', 'is a boolean'),
            self::parameter(14, 'flag', 'is a boolean'),
            self::parameter(33, 'other', 'is a boolean'),
        ]);
    }

    public function test_a_type_that_is_not_boolean_or_that_something_else_decides_is_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/allowed-parameters.php'], []);
    }

    public function test_a_plain_data_classs_constructor_is_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/allowed-properties.php'], []);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoBooleanMethodParametersRule::class);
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
