<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\Tests;

use IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\NoBooleanPropertiesRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\RequiresPhp;

/**
 * @extends RuleTestCase<NoBooleanPropertiesRule>
 */
final class NoBooleanPropertiesRuleTest extends RuleTestCase
{
    public function test_a_boolean_property_is_reported_unless_a_plain_data_class_holds_it(): void
    {
        $this->analyse([__DIR__ . '/data/reported-properties.php'], [
            self::property(14, 'isUrgent', 'is a boolean'),
            self::property(26, 'isUrgent', 'is a boolean'),
            self::property(38, 'isUrgent', 'is a boolean'),
            self::property(49, 'isUrgent', 'is a boolean'),
            self::property(54, 'retryable', 'is a boolean'),
            self::property(61, 'loaded', 'is a boolean'),
            self::property(64, 'seen', 'holds booleans'),
            self::property(67, 'documented', 'is a boolean'),
            self::property(70, 'list', 'holds booleans'),
            self::property(73, 'onToggle', 'is a function that is passed a boolean'),
            self::property(75, 'hidden', 'is a boolean'),
            self::property(82, 'hidden', 'is a boolean'),
            self::property(87, 'flag', 'is a boolean'),
            self::property(94, 'own', 'is a boolean'),
            self::property(100, 'flag', 'is a boolean'),
            self::property(113, 'value', 'is a boolean'),
        ]);
    }

    public function test_a_cache_of_what_a_predicate_gave_for_each_key_is_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/caches.php'], [
            self::property(22, 'stored', 'holds booleans'),
            self::property(25, 'storedBoth', 'holds booleans'),
            self::property(28, 'given', 'holds booleans'),
            self::property(31, 'started', 'holds booleans'),
            self::property(34, 'neverStored', 'holds booleans'),
            self::property(37, 'shared', 'holds booleans'),
            self::property(40, 'appended', 'holds booleans'),
            self::property(43, 'orNull', 'holds booleans'),
            self::property(45, 'last', 'is a boolean'),
            self::property(53, 'promoted', 'holds booleans'),
        ]);
    }

    #[RequiresPhp('>= 8.4.0')]
    public function test_a_property_an_interface_declares_is_reported_there_and_not_in_the_class_that_implements_it(): void
    {
        $this->analyse([__DIR__ . '/data/property-hooks.php'], [
            self::property(9, 'isOn', 'is a boolean'),
        ]);
    }

    public function test_a_plain_data_classs_property_and_one_that_is_not_boolean_are_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/allowed-properties.php'], []);
    }

    public function test_a_property_from_a_trait_is_reported_in_the_traits_file(): void
    {
        $trait = __DIR__ . '/data/trait-in-its-own-file.php';
        $errors = $this->gatherAnalyserErrors([__DIR__ . '/data/uses-a-trait-in-another-file.php', __DIR__ . '/data/trait-that-uses-a-trait.php', $trait]);

        self::assertCount(1, $errors);
        self::assertSame($trait, $errors[0]->getFile());
        self::assertSame(9, $errors[0]->getLine());
    }

    public function test_a_property_from_a_trait_that_is_not_analysed_such_as_a_packages_is_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/uses-a-trait-in-another-file.php'], []);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoBooleanPropertiesRule::class);
    }

    /**
     * @return array{string, int, string}
     */
    private static function property(int $line, string $name, string $boolean): array
    {
        return [
            "The property `\${$name}` {$boolean}, and `true` or `false` doesn't say what state it stands for.",
            $line,
            'Hold an enum whose cases name the states, or a sealed union where a state carries data.',
        ];
    }
}
