<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\StaticDelegation\Base;

use Smpita\TypeAs\Concerns\Instance\HandlesTypeFactory;
use Smpita\TypeAs\Contracts\FloatResolver;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;

trait ForwardsFloat
{
    use HandlesTypeFactory;

    /**
     * @throws TypeAsResolutionException
     */
    public static function float(mixed $value, ?float $default = null, ?FloatResolver $resolver = null): float
    {
        return static::instance()->float(value: $value, default: $default, resolver: $resolver);
    }

    public static function nullableFloat(mixed $value, ?float $default = null, ?FloatResolver $resolver = null): ?float
    {
        return static::instance()->nullableFloat(value: $value, default: $default, resolver: $resolver);
    }
}
