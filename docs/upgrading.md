## Upgrading
When a breaking change must occur, it will be documented here as well as what to do about it.

Reference: [Deprecations](signatures.md#deprecations)

## v5.0.0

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

### Resolvers

The resolvers received the following updates:
- All resolvers now hunt for `__to{Type}` and `to{Type}`.
- Method calls use `method_exists()` and `is_callable()` as gate.
- Backed enums resolve through their backing value (`$enum->value`), cast to the target type, during `int` and `string` resolution.

### Resolver method signature changes
All resolver `resolve()` return types are now nullable.

```php
// Replace
public function resolve(mixed $value, ?array $default = null, ?bool $wrap = true): array;
public function resolve(mixed $value, ?bool $default = null): bool;
public function resolve(string $class, mixed $value, ?object $default = null); // @return TClass
public function resolve(mixed $value, ?float $default = null): float;
public function resolve(mixed $value, ?int $default = null): int;
public function resolve(mixed $value, ?string $default = null): string;

// With
public function resolve(mixed $value, ?array $default = null, ?bool $wrap = true): ?array;
public function resolve(mixed $value, ?bool $default = null): ?bool;
public function resolve(string $class, mixed $value, ?object $default = null): ?object; // @return TClass|null
public function resolve(mixed $value, ?float $default = null): ?float;
public function resolve(mixed $value, ?int $default = null): ?int;
public function resolve(mixed $value, ?string $default = null): ?string;
```

Note: `ClassResolver::resolve()` has no native return type; the change is in its docblock.

### Removed Abstracts/Resolver.php base class
- The deprecated `Abstracts/Resolver.php` base class is removed.
- Throwing Exceptions has been removed as a resolvers concern.
- Custom resolvers may return `null` to interact with exception handler, but must implement a `Smpita\TypeAs\Contracts` interface.

### Custom error handling
Use the new `onError()` to customize the thrown message or exception. See [Custom Exceptions](../README.md#custom-exceptions). Exceptions must extend `TypeAsResolutionException`.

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
$carbon = \Carbon\Carbon::parse($mixed, $tx);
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
$carbon = $resolver->resolve($mixed, $tx);
TypeAs::class(\Carbon\Carbon::class, $carbon);
TypeAs::nullableClass(\Carbon\Carbon::class, $carbon);
```

---

## v2.0.0
If you use the class methods, you will encounter a breaking change.
```php
// Replace
TypeAs::asClass($mixed, $class);
TypeAs::asNullableClass($mixed, $class);

// With
TypeAs::class($class, $mixed);
TypeAs::nullableClass($class, $mixed);
```
