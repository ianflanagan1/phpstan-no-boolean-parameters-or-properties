<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoBooleanParametersOrProperties\Tests\data;

use Closure;
use DOMDocument;

final readonly class SignUpRequest
{
    /**
     * @param list<bool> $answers
     */
    public function __construct(
        public string $email,
        public bool $wantsNews,
        public array $answers,
    ) {
    }
}

final class SignUpRow
{
    public readonly bool $wantsNews;

    public function __construct(bool $wantsNews)
    {
        $this->wantsNews = $wantsNews;
    }
}

final class OtherProperties
{
    /** @var Closure(string): bool */
    private Closure $isLong;

    /** @var array<string, int|bool> */
    private array $settings = [];

    /** @var array<string, true> */
    private array $seen = [];

    private int|bool $either = 1;

    private $untyped = false;
}

final class PhpsProperty extends DOMDocument
{
    public bool $preserveWhiteSpace = false;
}
