<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\Resolvers\Base;

use Smpita\TypeAs\Concerns\ThrowsTypeAsResolutionExceptions;
use Smpita\TypeAs\Config\Resolvers;
use Smpita\TypeAs\Contracts\ArrayResolver;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;

trait ResolvesArrays
{
    use ThrowsTypeAsResolutionExceptions;

    private ArrayResolver $arrayResolver;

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
    public function array(mixed $value, ?array $default = null, ?ArrayResolver $resolver = null, ?bool $wrap = true): array
    {
        $resolver ??= $this->arrayResolver ??= Resolvers::arrayResolver();

        return $resolver->resolve(value: $value)
            ?? ($wrap !== false
                ? (\is_null($value) ? ($default ?? []) : [$value])
                : ($default ?? static::throwResolutionException($value, $resolver)));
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
    public function nullableArray(mixed $value, ?array $default = null, ?ArrayResolver $resolver = null, ?bool $wrap = true): ?array
    {
        $resolver ??= $this->arrayResolver ??= Resolvers::arrayResolver();

        return $resolver->resolve(value: $value)
            ?? ($wrap !== false
                ? (\is_null($value) ? ($default ?? []) : [$value])
                : $default);
    }
}
