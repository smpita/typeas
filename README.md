<div align="center">

# Guaranteed type control for PHP
Easily type your `mixed` signatures. Perfect for static analysis!

[![Total Downloads](https://img.shields.io/packagist/dt/smpita/typeas.svg?style=flat-square)](https://packagist.org/packages/smpita/typeas)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/smpita/typeas.svg?style=flat-square)](https://packagist.org/packages/smpita/typeas)
[![License](https://img.shields.io/packagist/l/smpita/typeas.svg?style=flat-square)](https://packagist.org/packages/smpita/typeas)

[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/smpita/typeas/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/smpita/typeas/actions?query=workflow%3Arun-tests+branch%3Amain)
[![Coverage Status](https://coveralls.io/repos/github/smpita/typeas/badge.svg)](https://coveralls.io/github/smpita/typeas)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/smpita/typeas/fix-php-code-style-issues.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/smpita/typeas/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)

[![FOSSA Status](https://app.fossa.com/api/projects/git%2Bgithub.com%2Fsmpita%2Ftypeas.svg?type=shield&issueType=security)](https://app.fossa.com/projects/git%2Bgithub.com%2Fsmpita%2Ftypeas?ref=badge_shield&issueType=security)
[![FOSSA Status](https://app.fossa.com/api/projects/git%2Bgithub.com%2Fsmpita%2Ftypeas.svg?type=shield&issueType=license)](https://app.fossa.com/projects/git%2Bgithub.com%2Fsmpita%2Ftypeas?ref=badge_shield&issueType=license)

</div>

---

## Table of Contents
- [Quick Start](#quick-start)
  - [Installation](#installation)
  - [Resolving Types](#resolving-types)
  - [Array Wrapping](#array-wrapping)
  - [Fluent Syntax](#fluent-syntax)
  - [Custom Exceptions](#custom-exceptions)
  - [Custom Resolvers](#custom-resolvers)
  - [Enum / Object Resolution](#enum--object-resolution)
  - [Helpers](#helpers)
- [Upgrade Guide](docs/upgrading.md)
- [Deprecations](#deprecations)
- [Testing](#testing)
- [Changelog](#changelog)
- [Security Vulnerabilities](#security-vulnerabilities)
- [Credits](#credits)
- [License](#license)

---

## Quick Start

### Installation

Install the package via composer:

```bash
composer require smpita/typeas
```

See [SIGNATURES](docs/signatures.md) for the full list of methods and signatures.

Upgrading? See the [Upgrade Guide](docs/upgrading.md) for breaking changes.

### Resolving types

[SIGNATURES#resolving](docs/signatures.md#resolving)

Pass a mixed variable to get a typed variable.

```php
use Smpita\TypeAs\TypeAs;

// Throws \Smpita\TypeAs\Exceptions\TypeAsResolutionException if $mixed can't resolve to the type.
$array = TypeAs::array($mixed); // wraps non-iterables by default instead of throwing. See Array Wrapping.
$bool = TypeAs::bool($mixed);
$class = TypeAs::class(Expected::class, $mixed);
$filterBool = TypeAs::filterBool($mixed);
$float = TypeAs::float($mixed);
$int = TypeAs::int($mixed);
$string = TypeAs::string($mixed);

// Returns null if $mixed can't resolve to the type.
$nullableArray = TypeAs::nullableArray($mixed);
$nullableBool = TypeAs::nullableBool($mixed);
$nullableClass = TypeAs::nullableClass(Expected::class, $mixed);
$nullableFilterBool = TypeAs::nullableFilterBool($mixed);
$nullableFloat = TypeAs::nullableFloat($mixed);
$nullableInt = TypeAs::nullableInt($mixed);
$nullableString = TypeAs::nullableString($mixed);
```

### Defaults

To suppress throwing exceptions, provide a default.

```php
use Smpita\TypeAs\TypeAs;

// Returns the default if passed null, or if $mixed can't resolve to the type.
$array = TypeAs::array($mixed, []);
$bool = TypeAs::bool($mixed, false);
$class = TypeAs::class(Expected::class, $mixed, new StdClass());
$filterBool = TypeAs::filterBool($mixed, false);
$float = TypeAs::float($mixed, 0.0);
$int = TypeAs::int($mixed, 0);
$string = TypeAs::string($mixed, '');

// Nullable types can specify defaults.
$nullableArray = TypeAs::nullableArray($mixed, []);
$nullableBool = TypeAs::nullableBool($mixed, false);
$nullableClass = TypeAs::nullableClass(Expected::class, $mixed, new StdClass());
$nullableFilterBool = TypeAs::nullableFilterBool($mixed, false);
$nullableFloat = TypeAs::nullableFloat($mixed, 0.0);
$nullableInt = TypeAs::nullableInt($mixed, 0);
$nullableString = TypeAs::nullableString($mixed, '');

// As a named parameter
$array = TypeAs::array(value: $mixed, default: []);
```

### Array Wrapping

[SIGNATURES#array](docs/signatures.md#array)

By default, `array()` will wrap non-iterables similar to `(array) $mixed` instead of throwing exceptions.

```php
use Smpita\TypeAs\TypeAs;

TypeAs::array('example'); // returns ['example']
TypeAs::array(['example']); // returns ['example']

/**
 * Disable array wrapping to get exceptions.
 * These throw \Smpita\TypeAs\Exceptions\TypeAsResolutionException
 */
TypeAs::array('example', wrap: false);
TypeAs::array('example', null, null, false);
```

---

## Fluent Syntax

As a convenience, TypeAs supports fluent syntax.
The `NonNullable` and `Nullable` fluent classes wrap the base TypeAs methods.
In performance critical environments, the [standard methods](#resolving-types) are recommended.

### Basic Usage

```php
use Smpita\TypeAs\TypeAs;

$array = TypeAs::type($mixed)->asArray();
$bool = TypeAs::type($mixed)->asBool();
$class = TypeAs::type($mixed)->asClass(Expected::class);
$filterBool = TypeAs::type($mixed)->asFilterBool();
$float = TypeAs::type($mixed)->asFloat();
$int = TypeAs::type($mixed)->asInt();
$string = TypeAs::type($mixed)->asString();
```

### Nullable

Chain `nullable()` for nullable returns.

Note: Moving between `NonNullable` and `Nullable` returns a new instance of the associated class.

```php
use Smpita\TypeAs\TypeAs;

$nullableArray = TypeAs::type($mixed)
    ->nullable()
    ->asArray();
```

```php
use Smpita\TypeAs\TypeAs;

$array = $typeAsNullableInstance
    ->nonNullable()
    ->asArray();
```

### Custom Resolver

Chain `using()` to resolve using a [Custom Resolver](#custom-resolvers).

```php
use Smpita\TypeAs\TypeAs;

$array = TypeAs::type($mixed)
    ->using(new CustomArrayResolver())
    ->asArray();
```

### Defaults

Chain `default()` to specify a default.

```php
use Smpita\TypeAs\TypeAs;

$array = TypeAs::type($mixed)
    ->default([])
    ->asArray();
```

### Wrapping

```php
TypeAs::type('')->noWrap()->asArray();
TypeAs::type('')->wrap(false)->asArray();
```

### Copying

```php
use Smpita\TypeAs\TypeAs;

$instance = TypeAs::type($mixed);

$assignment = $instance; // $assignment mutates when $instance changes.
$copy = $instance->copy(); // $copy is unaffected by changes to $instance.
$clone = clone $instance; // $clone is unaffected by changes to $instance.
```

### Accessing the config

```php
use Smpita\TypeAs\Fluent\Nullable;
use Smpita\TypeAs\Fluent\NonNullable;

// Returns \Smpita\TypeAs\Fluent\TypeConfig
$config = NonNullable::make()->config();
$config = Nullable::make()->config();
```

### Importing a config

```php
use Smpita\TypeAs\Fluent\Nullable;
use Smpita\TypeAs\Fluent\NonNullable;
use Smpita\TypeAs\Fluent\TypeConfig;

$config = new TypeConfig(
    fromValue: $mixed,
    defaultTo: $default,
    arrayWrap: null,
);

$nonNullable = NonNullable::make($config);
$nonNullable = (new NonNullable())->import($config);

$nullable = Nullable::make($config);
$nullable = (new Nullable())->import($config);
```

---

### Custom Exceptions

Use `onError()` to customize the throw message or exception.
- Exceptions must extend `Smpita\TypeAs\Exceptions\TypeAsResolutionException`

```php
use Smpita\TypeAs\TypeAs;

// Static API
// array() wraps by default, so disable wrapping to force a throw.
TypeAs::onError('Expected iterable, received %s', CustomResolutionException::class)
    ->array($mixed, wrap: false);

// Fluent API
TypeAs::type($mixed)
    ->onError('Expected iterable, received %s', CustomResolutionException::class)
    ->noWrap()
    ->asArray();
```

Both arguments are optional.

```php
// Custom message only
onError('Expected iterable, received %s')

// Custom Exception only
onError(exception: CustomResolutionException::class)
onError(null, CustomResolutionException::class)
```

---

### Custom Resolvers

Each base type has an associated interface located in `Smpita\TypeAs\Contracts` which you can implement to make your own resolvers.

Resolvers only resolve. They never throw; return `null` to signal failure. Non-nullable methods throw when `null` is returned by a resolver, nullable methods and defaults pass it through.

Simply implement the interface, then inject the resolver at any call site that needs it.

### Interfaces

All resolver contracts extend `Smpita\TypeAs\Contracts\TypeAsResolver`.

- `Smpita\TypeAs\Contracts\ArrayResolver`
- `Smpita\TypeAs\Contracts\BoolResolver`
- `Smpita\TypeAs\Contracts\FilterBoolResolver`
- `Smpita\TypeAs\Contracts\ClassResolver`
- `Smpita\TypeAs\Contracts\FloatResolver`
- `Smpita\TypeAs\Contracts\IntResolver`
- `Smpita\TypeAs\Contracts\StringResolver`

### Creating Custom Resolvers

Returning null signals failure. The framework will handle returning defaults and throwing.

```php
use Smpita\TypeAs\Contracts\StringResolver;

class CustomStringResolver implements StringResolver
{
    /**
     * Return null when unresolvable for default error handling.
     */
    public function resolve(mixed $value): ?string
    {
        /**
         * Your logic here
         *
         * See \Smpita\TypeAs\Resolvers for examples.
         */
    }
}
```

### Using Custom Resolvers

#### Resolver Injection

Inject a resolver to use it on a per call basis.

```php
use Smpita\TypeAs\TypeAs;

// Non-nullable methods
$array = TypeAs::array($mixed, resolver: new CustomArrayResolver());
$bool = TypeAs::bool($mixed, resolver: new CustomBoolResolver());
$class = TypeAs::class(Expected::class, $mixed, resolver: new CustomClassResolver());
$filterBool = TypeAs::filterBool($mixed, resolver: new CustomFilterBoolResolver());
$float = TypeAs::float($mixed, resolver: new CustomFloatResolver());
$int = TypeAs::int($mixed, resolver: new CustomIntResolver());
$string = TypeAs::string($mixed, resolver: new CustomStringResolver());

// Nullable methods use same resolver interface
$nullableArray = TypeAs::nullableArray($mixed, resolver: new CustomArrayResolver());
$nullableBool = TypeAs::nullableBool($mixed, resolver: new CustomBoolResolver());
$nullableClass = TypeAs::nullableClass(Expected::class, $mixed, resolver: new CustomClassResolver());
$nullableFilterBool = TypeAs::nullableFilterBool($mixed, resolver: new CustomFilterBoolResolver());
$nullableFloat = TypeAs::nullableFloat($mixed, resolver: new CustomFloatResolver());
$nullableInt = TypeAs::nullableInt($mixed, resolver: new CustomIntResolver());
$nullableString = TypeAs::nullableString($mixed, resolver: new CustomStringResolver());

// Or with positional params
$array = TypeAs::array($mixed, null, new CustomArrayResolver());
$string = TypeAs::string($mixed, null, new CustomStringResolver());
$nullableArray = TypeAs::nullableArray($mixed, null, new CustomArrayResolver());
$nullableString = TypeAs::nullableString($mixed, null, new CustomStringResolver());
```

---

## Enum / Object Resolution

[SIGNATURES#resolving](docs/signatures.md#resolving)

Backed enums resolve through their backing value then cast to the target type.

Objects may hook resolution by implementing magic `__to{Type}()` or regular `to{Type}()` methods.

| Resolver | Methods Tried |
|---|---|
| AsArray | `__toArray`, `toArray` |
| AsBool | `__toBool`, `toBool` |
| AsClass | n/a |
| AsFilterBool | `__toBool`, `toBool` |
| AsFloat | `__toFloat`, `toFloat` |
| AsInt | `__toInteger`, `__toInt`, `toInteger`, `toInt` |
| AsString | `__toString`, `toString` |

```php
use Smpita\TypeAs\TypeAs;

enum Suit: string { case Hearts = 'hearts'; }
enum Keys: string { case Secure = '4'; }

TypeAs::string(Suit::Hearts); // returns 'hearts'
TypeAs::int(Keys::Secure); // returns 4
```

---

## Helpers

[SIGNATURES#helpers](docs/signatures.md#helpers)

Helpers follow standard signature patterns.

```php
asClass(class: $expected, value: $mixed, default: $default, resolver: $resolver);
type($mixed)->default($default)->asClass($class);
```

### Global

```php
// Standard Helpers
$array = asArray($mixed);
$bool = asBool($mixed);
$class = asClass(Expected::class, $mixed);
$filterBool = asFilterBool($mixed);
$float = asFloat($mixed);
$int = asInt($mixed);
$string = asString($mixed);
$nullableArray = asNullableArray($mixed);
$nullableBool = asNullableBool($mixed);
$nullableClass = asNullableClass(Expected::class, $mixed);
$nullableFilterBool = asNullableFilterBool($mixed);
$nullableFloat = asNullableFloat($mixed);
$nullableInt = asNullableInt($mixed);
$nullableString = asNullableString($mixed);

// Fluent Helpers
$typed = type($mixed);
```

### Local

Each global helper has a local counterpart you can import if the global helper collides with another global method.

```php
use function Smpita\TypeAs\asArray as TypeAsArray;
use function Smpita\TypeAs\asBool as TypeAsBool;
use function Smpita\TypeAs\asClass as TypeAsClass;
use function Smpita\TypeAs\asFilterBool as TypeAsFilterBool;
use function Smpita\TypeAs\asFloat as TypeAsFloat;
use function Smpita\TypeAs\asInt as TypeAsInt;
use function Smpita\TypeAs\asString as TypeAsString;
use function Smpita\TypeAs\asNullableArray as TypeAsNullableArray;
use function Smpita\TypeAs\asNullableBool as TypeAsNullableBool;
use function Smpita\TypeAs\asNullableClass as TypeAsNullableClass;
use function Smpita\TypeAs\asNullableFilterBool as TypeAsNullableFilterBool;
use function Smpita\TypeAs\asNullableFloat as TypeAsNullableFloat;
use function Smpita\TypeAs\asNullableInt as TypeAsNullableInt;
use function Smpita\TypeAs\asNullableString as TypeAsNullableString;
use function Smpita\TypeAs\type as TypeAsType;
```
---

## Deprecations

Please see the [Upgrade Guide](docs/upgrading.md) and [SIGNATURES#deprecations](docs/signatures.md#deprecations) if you encounter a breaking change.

---

## Testing

```bash
composer test
```

---

## Changelog

Please see [RELEASES](https://github.com/smpita/typeas/releases) for more information on what has changed recently.

## Security Vulnerabilities

Please review [our security policy](https://github.com/smpita/typeas/security/advisories/new) on how to report security vulnerabilities.

## Credits

-   [Sean Pearce](https://github.com/smpita)
-   [All Contributors](https://github.com/smpita/typeas/graphs/contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.


[![FOSSA Status](https://app.fossa.com/api/projects/git%2Bgithub.com%2Fsmpita%2Ftypeas.svg?type=large)](https://app.fossa.com/projects/git%2Bgithub.com%2Fsmpita%2Ftypeas?ref=badge_large)
