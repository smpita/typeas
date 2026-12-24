<?php

use Smpita\TypeAs\TypeAs;
use Smpita\TypeAs\Contracts\ArrayResolver;
use Smpita\TypeAs\Contracts\BoolResolver;
use Smpita\TypeAs\Contracts\ClassResolver;
use Smpita\TypeAs\Contracts\FilterBoolResolver;
use Smpita\TypeAs\Contracts\FloatResolver;
use Smpita\TypeAs\Contracts\IntResolver;
use Smpita\TypeAs\Contracts\StringResolver;
use Smpita\TypeAs\Fluent\NonNullable;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;

if (!function_exists('type')) {
    function type(mixed $value): NonNullable
    {
        return TypeAs::type($value);
    }
}

if (!function_exists('asArray')) {
    /**
     * @template TValue
     * @template TDefault of array<array-key, mixed>|null = null
     * @template TWrap of bool|null = true
     *
     * @param  TValue  $value
     * @param  TDefault  $default
     * @param  TWrap  $wrap
     * @return (TValue is array
     *     ? TValue
     *     : (TWrap is true
     *         ? (TValue is null
     *             ? (TDefault is array
     *                 ? TDefault
     *                 : array{})
     *             : (TValue is object
     *                 ? array<array-key, mixed>
     *                 : array{TValue}))
     *         : (TDefault is array
     *             ? TDefault
     *             : (TValue is object
     *                 ? array<array-key, mixed>
     *                 : never))))
     *
     * @throws TypeAsResolutionException
     */
    function asArray(mixed $value, ?array $default = null, ?ArrayResolver $resolver = null, ?bool $wrap = true): array
    {
        return TypeAs::array($value, $default, $resolver, $wrap);
    }
}

if (!function_exists('asNullableArray')) {
    /**
     * @template TValue
     * @template TDefault of array<array-key, mixed>|null = null
     * @template TWrap of bool|null = true
     *
     * @param  TValue  $value
     * @param  TDefault  $default
     * @param  TWrap  $wrap
     * @return (TValue is array
     *     ? TValue
     *     : (TWrap is true
     *         ? (TValue is null
     *             ? (TDefault is array
     *                 ? TDefault
     *                 : array{})
     *             : (TValue is object
     *                 ? array<array-key, mixed>
     *                 : array{TValue}))
     *         : TDefault))
     */
    function asNullableArray(mixed $value, ?array $default = null, ?ArrayResolver $resolver = null, ?bool $wrap = true): ?array
    {
        return TypeAs::nullableArray($value, $default, $resolver, $wrap);
    }
}

if (!function_exists('asBool')) {
    /**
     * @throws TypeAsResolutionException
     */
    function asBool(mixed $value, ?bool $default = null, ?BoolResolver $resolver = null): bool
    {
        return TypeAs::bool($value, $default, $resolver);
    }
}

if (!function_exists('asNullableBool')) {
    function asNullableBool(mixed $value, ?bool $default = null, ?BoolResolver $resolver = null): ?bool
    {
        return TypeAs::nullableBool($value, $default, $resolver);
    }
}

if (!function_exists('asClass')) {
    /**
     * @template TClass of object
     * @template TDefault of TClass|null = null
     *
     * @param  class-string<TClass>  $class
     * @param  TDefault  $default
     * @return (TDefault is null
     *     ? TClass
     *     : TClass|TDefault
     * )
     *
     * @throws TypeAsResolutionException
     */
    function asClass(string $class, mixed $value, ?object $default = null, ?ClassResolver $resolver = null): object
    {
        return TypeAs::class($class, $value, $default, $resolver);
    }
}

if (!function_exists('asNullableClass')) {
    /**
     * @template TClass of object
     * @template TDefault of TClass|null = null
     *
     * @param  class-string<TClass>  $class
     * @param  TDefault  $default
     * @return (TDefault is null
     *     ? TClass|null
     *     : TClass|TDefault
     * )
     */
    function asNullableClass(string $class, mixed $value, ?object $default = null, ?ClassResolver $resolver = null): ?object
    {
        return TypeAs::nullableClass($class, $value, $default, $resolver);
    }
}

if (!function_exists('asFilterBool')) {
    function asFilterBool(mixed $value, ?bool $default = null, ?FilterBoolResolver $resolver = null): bool
    {
        return TypeAs::filterBool($value, $default, $resolver);
    }
}

if (!function_exists('asNullableFilterBool')) {
    function asNullableFilterBool(mixed $value, ?bool $default = null, ?FilterBoolResolver $resolver = null): ?bool
    {
        return TypeAs::nullableFilterBool($value, $default, $resolver);
    }
}

if (!function_exists('asFloat')) {
    /**
     * @throws TypeAsResolutionException
     */
    function asFloat(mixed $value, ?float $default = null, ?FloatResolver $resolver = null): float
    {
        return TypeAs::float($value, $default, $resolver);
    }
}

if (!function_exists('asNullableFloat')) {
    function asNullableFloat(mixed $value, ?float $default = null, ?FloatResolver $resolver = null): ?float
    {
        return TypeAs::nullableFloat($value, $default, $resolver);
    }
}

if (!function_exists('asInt')) {
    /**
     * @throws TypeAsResolutionException
     */
    function asInt(mixed $value, ?int $default = null, ?IntResolver $resolver = null): int
    {
        return TypeAs::int($value, $default, $resolver);
    }
}

if (!function_exists('asNullableInt')) {
    function asNullableInt(mixed $value, ?int $default = null, ?IntResolver $resolver = null): ?int
    {
        return TypeAs::nullableInt($value, $default, $resolver);
    }
}

if (!function_exists('asNullableString')) {
    function asNullableString(mixed $value, ?string $default = null, ?StringResolver $resolver = null): ?string
    {
        return TypeAs::nullableString($value, $default, $resolver);
    }
}

if (!function_exists('asString')) {
    /**
     * @throws TypeAsResolutionException
     */
    function asString(mixed $value, ?string $default = null, ?StringResolver $resolver = null): string
    {
        return TypeAs::string($value, $default, $resolver);
    }
}
