## Methods and Signatures

### Resolving

#### Conventions

- Non-nullable methods throw `\Smpita\TypeAs\Exceptions\TypeAsResolutionException` when the value cannot be resolved.
- Nullable methods never throw; they return `null` instead.
- Providing a `default` suppresses throwing: the default is returned when the value cannot be resolved.
- Resolvers signal failure by returning `null`. Non-nullable methods convert that into a throw; nullable methods and defaults pass it through.
- Backed enums resolve through their backing value (`$enum->value`), cast to the target type, during resolution.
- Objects may hook resolution by implementing `__toArray`/`toArray`, `__toFloat`/`toFloat`, `__toInteger`/`__toInt`/`toInteger`/`toInt`, `__toString`/`toString`, or `__toBool`/`toBool`. Method calls are gated by `is_callable()`.
- Use `onError(message, exception)` to customize the thrown message or swap in an exception that extends `TypeAsResolutionException`.

#### Array

```php
Smpita\TypeAs::array(mixed $value, ?array $default = null, ?ArrayResolver $resolver = null, ?bool $wrap = true): array

Smpita\TypeAs::nullableArray(mixed $value, ?array $default = null, ?ArrayResolver $resolver = null, ?bool $wrap = true): ?array
```

#### Boolean

```php
Smpita\TypeAs::bool(mixed $value, ?bool $default = null, ?BoolResolver $resolver = null): bool

Smpita\TypeAs::nullableBool(mixed $value, ?bool $default = null, ?BoolResolver $resolver = null): ?bool

// FILTER_VALIDATE_BOOL resolver
Smpita\TypeAs::filterBool(mixed $value, ?bool $default = null, ?FilterBoolResolver $resolver = null): bool

Smpita\TypeAs::nullableFilterBool(mixed $value, ?bool $default = null, ?FilterBoolResolver $resolver = null): ?bool
```

#### Class

```php
Smpita\TypeAs::class(string $class, mixed $value, ?object $default = null, ?ClassResolver $resolver = null): object

Smpita\TypeAs::nullableClass(string $class, mixed $value, ?object $default = null, ?ClassResolver $resolver = null): ?object
```

#### Float

```php
Smpita\TypeAs::float(mixed $value, ?float $default = null, ?FloatResolver $resolver = null): float

Smpita\TypeAs::nullableFloat(mixed $value, ?float $default = null, ?FloatResolver $resolver = null): ?float
```

#### Integer

```php
Smpita\TypeAs::int(mixed $value, ?int $default = null, ?IntResolver $resolver = null): int

Smpita\TypeAs::nullableInt(mixed $value, ?int $default = null, ?IntResolver $resolver = null): ?int
```

#### String

```php
Smpita\TypeAs::string(mixed $value, ?string $default = null, ?StringResolver $resolver = null): string

Smpita\TypeAs::nullableString(mixed $value, ?string $default = null, ?StringResolver $resolver = null): ?string
```

### Custom exceptions

```php
Smpita\TypeAs::onError(?string $message = null, ?string $exception = null): TypeFactory
```

### Fluent

#### TypeAs

```php
\Smpita\TypeAs\TypeAs::type($mixed): NonNullable
\Smpita\TypeAs\TypeAs::type($mixed)->onError(?string $message = null, ?string $exception = null): NonNullable;
```

#### `\Smpita\TypeAs\Concerns\Fluent\HandlesFluentCalls`
Trait methods common to NonNullable and Nullable
```php
make(?\Smpita\TypeAs\Fluent\TypeConfig $config = null): self
copy(): self
import(\Smpita\TypeAs\Fluent\TypeConfig $config): self
config(): \Smpita\TypeAs\Fluent\TypeConfig
nonNullable(): \Smpita\TypeAs\Fluent\NonNullable
nullable(): \Smpita\TypeAs\Fluent\Nullable

type(mixed $value): self
default(mixed $default): self
using(null|ArrayResolver|BoolResolver|ClassResolver|FloatResolver|IntResolver|StringResolver $resolver): self
wrap(bool $enabled = true): self
noWrap(): self // Inverse wrapper of wrap()

onError(?string $message = null, ?string $exception = null): self
```

#### `\Smpita\TypeAs\Fluent\NonNullable`

```php
asArray(): array
asBool(): bool
asFilterBool(): bool
asClass(string $class): object
asFloat(): float
asInt(): int
asString(): string
```

#### `\Smpita\TypeAs\Fluent\Nullable`

```php
asArray(): ?array
asBool(): ?bool
asFilterBool(): ?bool
asClass(string $class): ?object
asFloat(): ?float
asInt(): ?int
asString(): ?string
```

### Helpers

#### Array

```php
\Smpita\TypeAs\asArray(mixed $value, ?array $default = null, ?ArrayResolver $resolver = null, ?bool $wrap = true): array

\Smpita\TypeAs\asNullableArray(mixed $value, ?array $default = null, ?ArrayResolver $resolver = null, ?bool $wrap = true): ?array
```

#### Bool

```php
\Smpita\TypeAs\asBool(mixed $value, ?bool $default = null, ?BoolResolver $resolver = null): bool

\Smpita\TypeAs\asNullableBool(mixed $value, ?bool $default = null, ?BoolResolver $resolver = null): ?bool

\Smpita\TypeAs\asFilterBool(mixed $value, ?bool $default = null, ?FilterBoolResolver $resolver = null): bool

\Smpita\TypeAs\asNullableFilterBool(mixed $value, ?bool $default = null, ?FilterBoolResolver $resolver = null): ?bool
```

#### Class

```php
\Smpita\TypeAs\asClass(string $class, mixed $value, ?object $default = null, ?ClassResolver $resolver = null)

\Smpita\TypeAs\asNullableClass(string $class, mixed $value, ?object $default = null, ?ClassResolver $resolver = null): ?object
```

#### Float

```php
\Smpita\TypeAs\asFloat(mixed $value, ?float $default = null, ?FloatResolver $resolver = null): float

\Smpita\TypeAs\asNullableFloat(mixed $value, ?float $default = null, ?FloatResolver $resolver = null): ?float
```

#### Int

```php
\Smpita\TypeAs\asInt(mixed $value, ?int $default = null, ?IntResolver $resolver = null): int

\Smpita\TypeAs\asNullableInt(mixed $value, ?int $default = null, ?IntResolver $resolver = null): ?int
```

#### String

```php
\Smpita\TypeAs\asString(mixed $value, ?string $default = null, ?StringResolver $resolver = null): string

\Smpita\TypeAs\asNullableString(mixed $value, ?string $default = null, ?StringResolver $resolver = null): ?string
```

---

## Deprecations

See [Resolving](#Resolving) for current signatures.

See the [Upgrade Guide](upgrading.md#Upgrading) for tips on how to handle deprecations.

### All / Multiple types

#### Global Resolver registration

```php
// DEPRECATED in v5.0.0, REMOVED in v5.0.0

// Statics
Smpita\TypeAs::useDefaultResolvers(): void

Smpita\TypeAs::setArrayResolver(?\Smpita\TypeAs\Contracts\ArrayResolver $resolver): void
Smpita\TypeAs::setBoolResolver(?\Smpita\TypeAs\Contracts\BoolResolver $resolver): void
Smpita\TypeAs::setClassResolver(?\Smpita\TypeAs\Contracts\ClassResolver $resolver): void
Smpita\TypeAs::setFloatResolver(?\Smpita\TypeAs\Contracts\FloatResolver $resolver): void
Smpita\TypeAs::setIntResolver(?\Smpita\TypeAs\Contracts\IntResolver $resolver): void
Smpita\TypeAs::setStringResolver(?\Smpita\TypeAs\Contracts\StringResolver $resolver): void

Smpita\TypeAs::setNullableArrayResolver(?\Smpita\TypeAs\Contracts\NullableArrayResolver $resolver): void
Smpita\TypeAs::setNullableBoolResolver(?\Smpita\TypeAs\Contracts\NullableBoolResolver $resolver): void
Smpita\TypeAs::setNullableClassResolver(?\Smpita\TypeAs\Contracts\NullableClassResolver $resolver): void
Smpita\TypeAs::setNullableFloatResolver(?\Smpita\TypeAs\Contracts\NullableFloatResolver $resolver): void
Smpita\TypeAs::setNullableIntResolver(?\Smpita\TypeAs\Contracts\NullableIntResolver $resolver): void
Smpita\TypeAs::setNullableStringResolver(?\Smpita\TypeAs\Contracts\NullableStringResolver $resolver): void

// Fluent
type()->config()->resetResolvers(): void

type($mixed)->config()->setArrayResolver(?\Smpita\TypeAs\Contracts\ArrayResolver $resolver): void
type($mixed)->config()->setBoolResolver(?\Smpita\TypeAs\Contracts\BoolResolver $resolver): void
type($mixed)->config()->setClassResolver(?\Smpita\TypeAs\Contracts\ClassResolver $resolver): void
type($mixed)->config()->setFloatResolver(?\Smpita\TypeAs\Contracts\FloatResolver $resolver): void
type($mixed)->config()->setIntResolver(?\Smpita\TypeAs\Contracts\IntResolver $resolver): void
type($mixed)->config()->setStringResolver(?\Smpita\TypeAs\Contracts\StringResolver $resolver): void

type($mixed)->config()->setNullableArrayResolver(?\Smpita\TypeAs\Contracts\NullableArrayResolver $resolver): void
type($mixed)->config()->setNullableBoolResolver(?\Smpita\TypeAs\Contracts\NullableBoolResolver $resolver): void
type($mixed)->config()->setNullableClassResolver(?\Smpita\TypeAs\Contracts\NullableClassResolver $resolver): void
type($mixed)->config()->setNullableFloatResolver(?\Smpita\TypeAs\Contracts\NullableFloatResolver $resolver): void
type($mixed)->config()->setNullableIntResolver(?\Smpita\TypeAs\Contracts\NullableIntResolver $resolver): void
type($mixed)->config()->setNullableStringResolver(?\Smpita\TypeAs\Contracts\NullableStringResolver $resolver): void
```

```php
// DEPRECATED in v5.0.0, UPDATED in v5.0.0
// Promoted nullable resolvers to primary resolvers

Smpita\TypeAs::nullableArray(mixed $value, ?array $default = null, ?ArrayResolver $resolver = null, ?bool $wrap = true): ?array

Smpita\TypeAs::nullableBool(mixed $value, ?bool $default = null, ?BoolResolver $resolver = null): ?bool

Smpita\TypeAs::nullableClass(string $class, mixed $value, ?object $default = null, ?ClassResolver $resolver = null): ?object

Smpita\TypeAs::nullableFloat(mixed $value, ?float $default = null, ?FloatResolver $resolver = null): ?float

Smpita\TypeAs::nullableInt(mixed $value, ?int $default = null, ?IntResolver $resolver = null): ?int

Smpita\TypeAs::nullableString(mixed $value, ?string $default = null, ?StringResolver $resolver = null): ?string
```

### Array

```php
// DEPRECATED in v4.0.0, UPDATED in v4.0.0
// Swapped order of $wrap and $resolver parameters

Smpita\TypeAs::array(mixed $value, ?array $default = null, bool|array $wrap = true, ?ArrayResolver $resolver = null): array

Smpita\TypeAs::nullableArray(mixed $value, ?array $default = null, bool|array $wrap = true, ?NullableArrayResolver $resolver = null): ?array
```

### Carbon

```php
// DEPRECATED in v2.5.0, REMOVED in v3.0.0
// Removed Carbon feature

Smpita\TypeAs::carbon(mixed $value, DateTimeZone|string|null $tz = null, Carbon $default = null, CarbonResolver $resolver = null): Carbon

Smpita\TypeAs::nullableCarbon(mixed $value, DateTimeZone|string|null $tz = null, Carbon $default = null, NullableCarbonResolver $resolver = null): ?

Smpita\TypeAs::setCarbonResolver(?\Smpita\TypeAs\Contracts\CarbonResolver $resolver): void

Smpita\TypeAs::setNullableCarbonResolver(?\Smpita\TypeAs\Contracts\NullableCarbonResolver $resolver): void
```

### Class

```php
// DEPRECATED in v1.0.1, UPDATED in v2.0.0
// Swapped order of $value and $class parameters

\Smpita\TypeAs\asClass(mixed $value, string $class, object $default = null): object

\Smpita\TypeAs\asNullableClass(mixed $value, string $class, object $default = null): ?object
```
