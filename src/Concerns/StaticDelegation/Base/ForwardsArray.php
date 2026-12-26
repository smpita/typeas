<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\StaticDelegation\Base;

use Smpita\TypeAs\Concerns\Instance\HandlesTypeFactory;
use Smpita\TypeAs\Contracts\ArrayResolver;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;

trait ForwardsArray
{
    use HandlesTypeFactory;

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
     *     : (TWrap is false
     *         ? (TValue is object
     *             ? array<array-key, mixed>
     *             : (TDefault is array
     *                 ? TDefault
     *                 : never))
     *         : (TValue is null
     *             ? (TDefault is array
     *                 ? TDefault
     *                 : array{})
     *             : (TValue is object
     *                 ? array<array-key, mixed>
     *                 : array{TValue}))))
     *
     * @throws TypeAsResolutionException
     */
    public static function array(mixed $value, ?array $default = null, ?ArrayResolver $resolver = null, ?bool $wrap = true): array
    {
        return static::instance()->array(value: $value, default: $default, resolver: $resolver, wrap: $wrap);
    }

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
     *     : (TWrap is false
     *         ? array<array-key, mixed>|null
     *         : (TValue is null
     *             ? (TDefault is array
     *                 ? TDefault
     *                 : array{})
     *             : (TValue is object
     *                 ? array<array-key, mixed>
     *                 : array{TValue}))))
     */
    public static function nullableArray(mixed $value, ?array $default = null, ?ArrayResolver $resolver = null, ?bool $wrap = true): ?array
    {
        return static::instance()->nullableArray(value: $value, default: $default, resolver: $resolver, wrap: $wrap);
    }
}
