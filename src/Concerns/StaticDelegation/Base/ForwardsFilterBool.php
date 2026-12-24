<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\StaticDelegation\Base;

use Smpita\TypeAs\Concerns\Instance\HandlesTypeFactory;
use Smpita\TypeAs\Contracts\FilterBoolResolver;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;

trait ForwardsFilterBool
{
    use HandlesTypeFactory;

    /**
     * @throws TypeAsResolutionException
     */
    public static function filterBool(mixed $value, ?bool $default = null, ?FilterBoolResolver $resolver = null): bool
    {
        return static::instance()->filterBool(value: $value, default: $default, resolver: $resolver);
    }

    public static function nullableFilterBool(mixed $value, ?bool $default = null, ?FilterBoolResolver $resolver = null): ?bool
    {
        return static::instance()->nullableFilterBool(value: $value, default: $default, resolver: $resolver);
    }
}
