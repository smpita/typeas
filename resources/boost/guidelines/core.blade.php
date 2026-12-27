# TypeAs

Narrows `mixed` to a concrete type. Prefer over PHP casts when null control matters.

| Entry | Non-nullable | Nullable |
|---|---|---|
| Global helper | `asInt($value)` | `asNullableInt($value)` |
| Static | `TypeAs::int($value)` | `TypeAs::nullableInt($value)` |
| Fluent | `type($value)->asInt()` | `type($value)->nullable()->asInt()` |

`type()` and `TypeAs::type()` return `Smpita\TypeAs\Fluent\NonNullable`. `NonNullable::make(?TypeConfig)` / `Nullable::make(?TypeConfig)` build directly; both default to a fresh `TypeConfig`.

Namespaced helpers (`Smpita\TypeAs\asInt()` and siblings) mirror the global.

## Signatures

Statics mirror the helpers. Resolver contracts live in `Smpita\TypeAs\Contracts`.

| Type | Signature | Nullable variant |
|---|---|---|
| array | `asArray(mixed $value, ?array $default = null, ?ArrayResolver $resolver = null, ?bool $wrap = true): array` | `asNullableArray(same): ?array` |
| bool | `asBool(mixed $value, ?bool $default = null, ?BoolResolver $resolver = null): bool` | `asNullableBool(same): ?bool` |
| class | `asClass(string $class, mixed $value, ?object $default = null, ?ClassResolver $resolver = null): object` | `asNullableClass(same): ?object` |
| filterBool | `asFilterBool(mixed $value, ?bool $default = null, ?FilterBoolResolver $resolver = null): bool` | `asNullableFilterBool(same): ?bool` |
| float | `asFloat(mixed $value, ?float $default = null, ?FloatResolver $resolver = null): float` | `asNullableFloat(same): ?float` |
| int | `asInt(mixed $value, ?int $default = null, ?IntResolver $resolver = null): int` | `asNullableInt(same): ?int` |
| string | `asString(mixed $value, ?string $default = null, ?StringResolver $resolver = null): string` | `asNullableString(same): ?string` |

## Resolution

| `$default` | succeeds | fails |
|---|---|---|
| not `null` | resolved value | `$default` |
| is `null` | resolved value | throw `TypeAsResolutionException` (non-nullable) · `null` (nullable) |

`$default` is consulted if it is not `null`. Falsy defaults — `false`, `0`, `""`, `[]` — count.

**`array` differs.** With `wrap: true` (the default) a failed resolution becomes `[$value]` — or `$default ?? []` for `null` input — so it never throws. With `wrap: false` it follows the table.

## Coercion

| Type | Non-null input → |
|---|---|
| array | array → as-is; otherwise `[$value]` when `wrap: true` (object hooks first) |
| bool | `boolval()` over bool, int, float, string, resource, array. Never throws for non-null input |
| class | `$value instanceof $class` |
| filterBool | bool → as-is; otherwise `filter_var($value, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE)` |
| float | double → as-is; `floatval()` over bool, string, int, resource |
| int | integer → as-is; `intval()` over bool, string, float, resource |
| string | string → as-is; `strval()` over bool, int, float, resource |

Array input is unresolvable for filterBool, float, int, string → `$default` or throw.

`filterBool` accepts `1`, `true`, `yes`, `on` (any case, surrounding whitespace tolerated), int `1` and float `1.0` → `true`; `0`, `false`, `no`, `off`, `""`, int `0` and float `0.0` → `false`; everything else → `null`.

A closed resource reports `gettype()` as `"resource (closed)"`, so int, float, string and filterBool treat it as unresolvable. Bool still casts it.

## Object hooks

Consulted in order; the first hook returning a non-`null` value wins.

| Type | Hooks, in order |
|---|---|
| array | `__toArray`, `toArray` |
| bool, filterBool | `__toBool`, `toBool` |
| class | none — `instanceof` only |
| float | `__toFloat`, `toFloat` |
| int | `__toInteger`, `__toInt`, `toInteger`, `toInt` |
| string | `__toString`, `toString` |

- Gate: `method_exists()` **and** `is_callable()`. Private and protected hooks are skipped; static hooks run.
- Hook returns `null` → consult the next hook.
- Hook returns a non-`null` value of the wrong type → **stops**; result is `null`, or `boolval($value)` for bool. Later hooks are not consulted.
- A hook that throws propagates its exception.
- `BackedEnum` skips hooks for bool, filterBool, float, int and string — the backing value is cast instead; a `filterBool` backing that doesn't filter is unresolvable → `$default` or throw. `array` consults hooks like any other object.

## Errors

`TypeAsResolutionException` extends `UnexpectedValueException`.

Message = `sprintf($message, $runtimeType, $resolverName)`.

- `$runtimeType` — `get_class()` for objects, else `gettype()`: `"boolean"`, `"integer"`, `"double"`, `"string"`, `"NULL"`, `"array"`, `"resource"`.
- `$resolverName` — basename of the resolver class. `App\Resolvers\MyResolver` → `MyResolver`.
- Default template — `"Resolution error converting %s [%s]"`.

`TypeAs::onError(?string $message = null, ?string $exception = null): TypeFactory` returns a new instance; the shared one is untouched.

Fluent `->onError(?string $message = null, ?string $exception = null)` stores both on the config and applies them at the terminal call.

`$exception` must be `null` or extend `TypeAsResolutionException`, else `InvalidArgumentException: Must extend TypeAsResolutionException: {class}`. Raised by `TypeAs::onError()` and by every fluent terminal call — nullable ones included. Nullable terminals never throw `TypeAsResolutionException`.

```php
class MyException extends \Smpita\TypeAs\Exceptions\TypeAsResolutionException {}

TypeAs::onError('Failed: %s [via %s]', MyException::class)->array(null, wrap: false);
// throws MyException: "Failed: NULL [via AsArray]"

type([])->onError('value type: %s [%s]')->asString();
// throws TypeAsResolutionException: "value type: array [AsString]"

type(null)->onError('%s [%s]')->asString();
// throws TypeAsResolutionException: "NULL [AsString]"
```

## Resolver injection

Pass a resolver implementing one contract, or `null` to use the built-in.

```php
type('x')->using(new MyIntResolver)->asInt(); // 42 — resolver output, not intval('x')
TypeAs::int('x', null, new MyIntResolver); // 42
asInt('x', null, new MyIntResolver); // 42
```

## Fluent API

### Chainable — return `$this` except `copy()`, `nonNullable()`, `nullable()`

| Method | Notes |
|---|---|
| `type(mixed $value)` | Sets the input value |
| `default(mixed $default)` | `null` until set; fallback when resolution fails; must resolve as the terminal type or be dropped |
| `using(Resolver\|null)` | Sets the resolver matching its contract; `null` clears |
| `wrap(?bool $enabled = true)` | Array auto-wrapping |
| `noWrap()` | `wrap(false)` |
| `onError(?string $message = null, ?string $exception = null)` | `null` reverts to defaults |
| `copy()` | New builder and new `TypeConfig`; scalars isolated, resolver objects shared |
| `import(TypeConfig $config)` | Replaces the config; the builder shares the given instance |
| `nonNullable()` | `NonNullable` |
| `nullable()` | `Nullable` |

`nonNullable()` and `nullable()` hand back a builder over the **same** `TypeConfig` — mutating either mutates the original.

### Terminal

`NonNullable` — `asArray(): array`, `asBool(): bool`, `asClass(string $class): object`, `asFilterBool(): bool`, `asFloat(): float`, `asInt(): int`, `asString(): string`.

`Nullable` — same names, nullable returns: `?array`, `?bool`, `?object`, `?bool`, `?float`, `?int`, `?string`.

## Examples

```php
asArray(''); // ['']
asNullableArray('', wrap: false); // null
asNullableArray('', default: [], wrap: false); // []
type('')->noWrap()->asArray(); // throws TypeAsResolutionException

asNullableFilterBool('a'); // null
asNullableFilterBool('a', false); // false

asClass(Exception::class, new Exception()); // Exception instance
asClass(Exception::class, new stdClass(), new TypeError()); // TypeError — the $default
asNullableClass(Exception::class, new stdClass()); // null

asBool(new stdClass()); // true
asBool(0); // false

type(null)->asString(); // throws TypeAsResolutionException
type(null)->nullable()->asString(); // null
type([])->nullable()->asString(); // null
type([])->nonNullable()->asString(); // throws TypeAsResolutionException
```
