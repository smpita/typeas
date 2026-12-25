## Upgrading
When a breaking change must occur, it will be documented here as well as what to do about it.

Reference: [Deprecations](signatures.md#deprecations)

## v5.0.0

### Overview
- [Breaking change](#global-resolver-registration): global resolver registration removed; [inject resolvers at each call site](../README.md#using-custom-resolvers).
- [Breaking change](#nullable-resolvers-removed): nullable resolvers removed; the primary resolver now covers nullable methods too.
- [Breaking change](#resolver-method-signature-changes): resolver `resolve()` signatures changed; the `$default` and `$wrap` parameters were removed.
- [Breaking change](#removed-abstractsresolverphp-base-class): the `Abstracts/Resolver` base class removed; custom resolvers implement a `Contracts` interface instead.
- [New behavior](#resolvers): all resolvers only resolve; they never throw, or handle defaults. `null` signals failure.
- [New behavior](#resolvers): backed enums cast through their backing value during `bool`, `filterBool`, `float`, `int`, and `string` resolution; previously these threw.
- [Bug fix](#array-resolution): `array(null)` now produces `[]` instead of `[null]` when wrapping is enabled.
- [Bug fix](#array-resolution): `array($mixed, wrap: null)` is no longer interpreted as `wrap: false`.

### Global Resolver Registration

Global resolver registration methods have been removed due to unavoidable state leaks when dependencies also set global resolvers.
You must now [inject custom resolvers](../README.md#using-custom-resolvers) at any call sites that need them.

Search for:
- `useDefaultResolvers()`
- `setArrayResolver()`
- `setBoolResolver()`
- `setClassResolver()`
- `setFloatResolver()`
- `setIntResolver()`
- `setStringResolver()`
- `setNullableArrayResolver()`
- `setNullableBoolResolver()`
- `setNullableClassResolver()`
- `setNullableFloatResolver()`
- `setNullableIntResolver()`
- `setNullableStringResolver()`
- `resetResolvers()`

### Nullable Resolvers Removed

Registered resolvers now apply to both the non-nullable and nullable methods. There are no separate nullable resolvers.

Search for:
- `NullableArrayResolver`
- `NullableBoolResolver`
- `NullableClassResolver`
- `NullableFloatResolver`
- `NullableIntResolver`
- `NullableStringResolver`
- `AsNullableArray`
- `AsNullableBool`
- `AsNullableClass`
- `AsNullableFloat`
- `AsNullableInt`
- `AsNullableString`
- `AsNullableFilterBool`
- `Resolvers\Extensions`

```php
// Replace
class CustomResolver implements NullableBoolResolver {}

// With
class CustomResolver implements BoolResolver {}
```

The built-in `AsFilterBool` moved from `Resolvers\Extensions` to `Resolvers\Base`.

### Resolver Method Signature Changes

All resolver `resolve()` signatures changed: the `$default` and `$wrap` parameters were removed, return types are now nullable, and resolvers signal failure by returning `null` instead of throwing.

```php
// Replace
public function resolve(mixed $value, ?array $default = null, ?bool $wrap = true): array;
public function resolve(mixed $value, ?bool $default = null): bool;
public function resolve(string $class, mixed $value, ?object $default = null); // @return TClass
public function resolve(mixed $value, ?float $default = null): float;
public function resolve(mixed $value, ?int $default = null): int;
public function resolve(mixed $value, ?string $default = null): string;

// With
public function resolve(mixed $value): ?array;
public function resolve(mixed $value): ?bool;
public function resolve(string $class, mixed $value): ?object; // @return TClass|null
public function resolve(mixed $value): ?float;
public function resolve(mixed $value): ?int;
public function resolve(mixed $value): ?string;
```

Note: `ClassResolver::resolve()` now has a native `?object` return type. A `FilterBoolResolver` contract is new: `resolve(mixed $value): ?bool`.

### Resolvers

The resolvers received the following updates:
- Backed enums resolve through their backing value (`$enum->value`), cast to the target type, during `bool`, `filterBool`, `float`, `int`, and `string` resolution. Previously `int`, `string`, and `float` of a backed enum threw a `TypeAsResolutionException`, and `bool()` of an enum was always `true`.
- `bool` and `filterBool` now hunt for `__toBool()` and `toBool()` on objects; `int` also hunts for `__toInt()` and `toInt()`.
- Method calls use `method_exists()` and `is_callable()` as gate.

### Array Resolution

- `array(null)` and `nullableArray(null)` now return `[]`; they previously wrapped to `[null]`.
- `wrap: null` is now treated as `true` and wraps; it was previously treated as `false`.

### Removed Abstracts/Resolver.php Base Class
- The `Abstracts/Resolver.php` base class is removed.
- Custom resolvers must implement a `Smpita\TypeAs\Contracts` interface and return `null` to signal failure.
- Throwing Exceptions has been removed as a resolvers concern.

---

## v4.0.0

If you disable array wrapping by using positional parameters, you will encounter a breaking change.
```php
// Replace
TypeAs::array($mixed, $wrap);
TypeAs::nullableArray($mixed, $wrap);

// With
TypeAs::array($mixed, wrap: $wrap);
TypeAs::nullableArray($mixed, wrap: $wrap);
```

---

## v3.0.0

If you use the Carbon methods, you will encounter a breaking change.
```php
// Replace
TypeAs::carbon($mixed, $tz);
TypeAs::nullableCarbon($mixed, $tz);

// With
$carbon = \Carbon\Carbon::parse($mixed, $tz);
TypeAs::class(\Carbon\Carbon::class, $carbon);
TypeAs::nullableClass(\Carbon\Carbon::class, $carbon);
```

These methods have no equivalent and must be removed.
You may still use the resolvers to build your carbon instance and pass it to the class method.
```php
// Replace
TypeAs::setCarbonResolver($resolver);
TypeAs::setNullableCarbonResolver($resolver);

// with this but at the previous TypeAs::carbon() calls.
$carbon = $resolver->resolve($mixed, $tz);
TypeAs::class(\Carbon\Carbon::class, $carbon);
TypeAs::nullableClass(\Carbon\Carbon::class, $carbon);
```

---

## v2.0.0

If you use the class method with positional parameters, you will encounter a breaking change. The `$class` and `$value` parameters swapped order.
```php
// Replace
TypeAs::class($mixed, $class);
TypeAs::nullableClass($mixed, $class);

// With
TypeAs::class($class, $mixed);
TypeAs::nullableClass($mixed, $class);
```
