<?php

declare(strict_types=1);

namespace Smpita\TypeAs\Concerns\StaticDelegation\Base;

use Smpita\TypeAs\Concerns\Instance\HandlesTypeFactory;
use Smpita\TypeAs\Contracts\StringResolver;
use Smpita\TypeAs\Exceptions\TypeAsResolutionException;

trait ForwardsString
{
    use HandlesTypeFactory;

    /**
     * @throws TypeAsResolutionException
     */
    public static function string(mixed $value, ?string $default = null, ?StringResolver $resolver = null): string
    {
        return static::instance()->string(value: $value, default: $default, resolver: $resolver);
    }

    public static function nullableString(mixed $value, ?string $default = null, ?StringResolver $resolver = null): ?string
    {
        return static::instance()->nullableString(value: $value, default: $default, resolver: $resolver);
    }
}
