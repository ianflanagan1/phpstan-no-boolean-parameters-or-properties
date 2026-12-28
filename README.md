# phpstan-no-boolean-parameters-or-properties

PHPStan rules that report a boolean parameter or property. `sendEmail($to, true)` doesn't say what `true` chooses, two booleans swapped still type-check, and a boolean can't gain a third value. An enum names each choice, and a sealed union does where a choice carries data.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-boolean-parameters-or-properties
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-boolean-parameters-or-properties/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## What it reports

A parameter or property whose type is boolean, by its native type or its PHPDoc. A type is boolean when it is:

- `bool`, `true` or `false`, or one of them or `null`
- an array or one of PHP's own iterables of them, at any depth: `list<bool>`, `array<string, bool>`, `Generator<int, bool>`
- a function type that is passed one: `Closure(bool): void`

```php
interface Mailer
{
    public function send(string $to, bool $urgent): void;   // reported
}

final readonly class Email
{
    private function __construct(
        public string $to,
        public bool $isUrgent,                              // reported
    ) {
    }
}
```

| Identifier | Reports |
|---|---|
| `noBooleanParametersOrProperties.parameter` | A parameter of a function, method, closure or arrow function, an interface's and an abstract method's among them |
| `noBooleanParametersOrProperties.property` | A property, a promoted parameter among them |

A type that a project's own class or interface declares is reported there, and not again in each class that takes it from there.

## What it allows

- a boolean result, `Closure(int): bool` among them
- a union with a type that isn't boolean, such as `bool|int|string`, and an array shape, which names each value it holds
- a parameter or property of a template type whose bound isn't boolean, whatever a use binds it to, and a type argument, such as `ImmutableList<bool>`
- an array or iterable that holds only `true`, such as `array<string, true>`. It is PHP's way to write a set, and its `true` carries no yes or no to misread. This differs on purpose from [go-analyzer-no-boolean-parameters-or-fields](https://github.com/ianflanagan1/go-analyzer-no-boolean-parameters-or-fields), which reports `map[string]bool` used as a set because Go can write `map[string]struct{}`, and PHP has no such type. A bare `true`, `array<string, false>` and `array<string, bool>` are reported.
- a plain-data class's constructor and properties: a class with a public constructor, only readonly properties and no other method, such as one that holds a JSON request
- a parameter or property that a class or interface of PHP's or of a package (one in a file under a `vendor/` directory) has, in a class that overrides, implements or redeclares it. A constructor counts only where that one is abstract or an interface's, since PHP holds it to no other.
- a parameter of a closure passed to a parameter that takes a function, which decides what the closure is passed
- a parameter of a test method with PHPUnit's `#[DataProvider]`, `#[DataProviderExternal]`, `#[TestWith]` or `#[TestWithJson]`, a column of its table of cases
- a cache of a predicate's results: a private array of `bool` that the class stores into by key, only what it computed and never a literal `true` or `false`, and that is given no other array than `[]`

```php
/** @var array<string, bool> */
private array $long = [];                       // allowed: $this->long[$word] ??= self::isLong($word);
```

## What it doesn't find

- the PHPDoc of a closure, which PHPStan doesn't read
- a closure written inside another that is passed to a function, since PHPStan doesn't tell the two apart there
- a property or method that only a `@property` or `@method` tag declares

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The tests in `tests/` are built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
